<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class CompaniesTest extends TestCase
{
    public function testCrudRoundTrip(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::companyWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::companyWire(sizeBand: '51-200')),
            TestClientFactory::jsonResponse(TestClientFactory::companyWire()),
            TestClientFactory::jsonResponse(TestClientFactory::companyWire(name: 'Acme Inc')),
            new \GuzzleHttp\Psr7\Response(204),
        ], $history);

        $page = $client->companies()->listFiltered(personIds: ['per_1']);
        self::assertSame('com_01TEST', $page->data[0]->id);
        self::assertSame('startup', $page->data[0]->stage);
        self::assertFalse($page->data[0]->isOwn);
        self::assertNull($page->data[0]->sizeBand);

        $got = $client->companies()->get('com_01TEST');
        self::assertSame('Acme', $got->name);
        self::assertSame('51-200', $got->sizeBand);

        $created = $client->companies()->create(['name' => 'Acme', 'domain' => 'acme.test']);
        self::assertSame('com_01TEST', $created->id);

        $updated = $client->companies()->update('com_01TEST', ['name' => 'Acme Inc']);
        self::assertSame('Acme Inc', $updated->name);

        $client->companies()->delete('com_01TEST');

        /** @var RequestInterface $listReq */
        $listReq = $history[0]['request'];
        parse_str($listReq->getUri()->getQuery(), $query);
        self::assertSame('per_1', $query['person_id']);

        self::assertSame('GET', $history[1]['request']->getMethod());
        self::assertSame('POST', $history[2]['request']->getMethod());
        self::assertSame('PATCH', $history[3]['request']->getMethod());
        self::assertSame('DELETE', $history[4]['request']->getMethod());
    }
}
