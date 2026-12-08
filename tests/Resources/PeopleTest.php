<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class PeopleTest extends TestCase
{
    public function testListParsesEnvelopeAndRepeatedFilters(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::personWire()],
                'next_cursor' => 'cur_next',
            ]),
        ], $history);

        $page = $client->people()->listFiltered(
            q: 'alex',
            companyIds: ['com_1', 'com_2'],
            limit: 10,
        );

        self::assertCount(1, $page->data);
        self::assertSame('per_01TEST', $page->data[0]->id);
        self::assertSame('Alex Rivera', $page->data[0]->name);
        self::assertSame('cur_next', $page->nextCursor);
        self::assertTrue($page->hasMore());

        /** @var RequestInterface $request */
        $request = $history[0]['request'];
        self::assertSame('GET', $request->getMethod());
        $qs = $request->getUri()->getQuery();
        self::assertStringContainsString('q=alex', $qs);
        self::assertStringContainsString('company_id=com_1', $qs);
        self::assertStringContainsString('company_id=com_2', $qs);
        self::assertStringContainsString('limit=10', $qs);
    }

    public function testCreateAndUpdateSendSnakeCaseBody(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse(TestClientFactory::personWire()),
            TestClientFactory::jsonResponse(TestClientFactory::personWire(name: 'Alex R')),
        ], $history);

        $created = $client->people()->create([
            'name' => 'Alex Rivera',
            'preferred_channel' => 'email',
        ]);
        self::assertSame('per_01TEST', $created->id);

        $updated = $client->people()->update('per_01TEST', [
            'name' => 'Alex R',
            'email' => null,
        ]);
        self::assertSame('Alex R', $updated->name);

        /** @var RequestInterface $createReq */
        $createReq = $history[0]['request'];
        self::assertSame('POST', $createReq->getMethod());
        $createBody = json_decode((string) $createReq->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(['name' => 'Alex Rivera', 'preferred_channel' => 'email'], $createBody);

        /** @var RequestInterface $patchReq */
        $patchReq = $history[1]['request'];
        self::assertSame('PATCH', $patchReq->getMethod());
        $patchBody = json_decode((string) $patchReq->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(['name' => 'Alex R', 'email' => null], $patchBody);
    }

    public function testPaginateWalksCursors(): void
    {
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::personWire('per_1', 'One')],
                'next_cursor' => 'c2',
            ]),
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::personWire('per_2', 'Two')],
                'next_cursor' => null,
            ]),
        ]);

        $names = [];
        foreach ($client->people()->paginate(['limit' => 1]) as $person) {
            $names[] = $person->name;
        }

        self::assertSame(['One', 'Two'], $names);
    }

    public function testFindByEmailReturnsExactCaseInsensitiveMatch(): void
    {
        $history = [];
        $other = TestClientFactory::personWire('per_OTHER', 'Alexandra');
        $other['email'] = 'alex@example.com.au';
        $match = TestClientFactory::personWire('per_MATCH');
        $match['email'] = 'Alex@Example.com';

        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse(['data' => [$other], 'next_cursor' => 'cur_2']),
            TestClientFactory::jsonResponse(['data' => [$match], 'next_cursor' => null]),
        ], $history);

        $person = $client->people()->findByEmail(' ALEX@example.com ');

        self::assertNotNull($person);
        self::assertSame('per_MATCH', $person->id);
        self::assertCount(2, $history);
        self::assertStringContainsString('q=alex%40example.com', $history[0]['request']->getUri()->getQuery());
    }

    public function testFindByEmailReturnsNullWithoutExactMatch(): void
    {
        $partial = TestClientFactory::personWire();
        $partial['email'] = 'alex@example.com.au';

        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse(['data' => [$partial], 'next_cursor' => null]),
        ]);

        self::assertNull($client->people()->findByEmail('alex@example.com'));
    }

    public function testFindByEmailSkipsRequestForBlankEmail(): void
    {
        $history = [];
        $client = TestClientFactory::make([], $history);

        self::assertNull($client->people()->findByEmail('  '));
        self::assertCount(0, $history);
    }
}
