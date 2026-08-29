<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;

final class DealsTest extends TestCase
{
    public function testListAndCreate(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::dealWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::dealWire()),
        ], $history);

        $page = $client->deals()->listFiltered(
            q: 'renewal',
            companyIds: ['com_01TEST'],
            stageIds: ['stage_01TEST'],
        );
        self::assertSame(10000, $page->data[0]->valueCents);
        self::assertSame('USD', $page->data[0]->currency);
        self::assertSame('com_01TEST', $page->data[0]->companyId);

        $deal = $client->deals()->create([
            'name' => 'Acme renewal',
            'company_id' => 'com_01TEST',
            'stage_id' => 'stage_01TEST',
            'value_cents' => 10000,
            'currency' => 'USD',
        ]);
        self::assertSame('deal_01TEST', $deal->id);

        parse_str($history[0]['request']->getUri()->getQuery(), $query);
        self::assertSame('renewal', $query['q']);
        self::assertSame('com_01TEST', $query['company_id']);
        self::assertSame('stage_01TEST', $query['stage_id']);
    }
}
