<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use GuzzleHttp\Psr7\Response;
use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class PositionsTest extends TestCase
{
    public function testListCreateUpdateTitle(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::positionWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::positionWire()),
            TestClientFactory::jsonResponse(array_merge(
                TestClientFactory::positionWire(),
                ['title' => 'CEO'],
            )),
            new Response(204),
        ], $history);

        $page = $client->positions()->listFiltered(
            personIds: ['per_01TEST'],
            companyIds: ['com_01TEST'],
        );
        self::assertSame('pos_01TEST', $page->data[0]->id);
        self::assertSame('CTO', $page->data[0]->title);
        self::assertSame('per_01TEST', $page->data[0]->personId);

        $created = $client->positions()->create([
            'person_id' => 'per_01TEST',
            'company_id' => 'com_01TEST',
            'title' => 'CTO',
        ]);
        self::assertSame('pos_01TEST', $created->id);

        $updated = $client->positions()->update('pos_01TEST', ['title' => 'CEO']);
        self::assertSame('CEO', $updated->title);

        $client->positions()->delete('pos_01TEST');

        /** @var RequestInterface $listReq */
        $listReq = $history[0]['request'];
        $qs = $listReq->getUri()->getQuery();
        self::assertStringContainsString('person_id=per_01TEST', $qs);
        self::assertStringContainsString('company_id=com_01TEST', $qs);

        $createBody = json_decode((string) $history[1]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('CTO', $createBody['title']);

        $patchBody = json_decode((string) $history[2]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(['title' => 'CEO'], $patchBody);
    }
}
