<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;

final class OpportunitiesTest extends TestCase
{
    public function testListCreateUpdate(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::opportunityWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::opportunityWire()),
            TestClientFactory::jsonResponse(array_merge(
                TestClientFactory::opportunityWire(),
                ['summary' => 'Apply Q3'],
            )),
        ], $history);

        $page = $client->opportunities()->listFiltered(kind: 'Accelerator');
        self::assertSame('opp_01TEST', $page->data[0]->id);
        self::assertNull($page->data[0]->companyId);

        $created = $client->opportunities()->create([
            'name' => 'Y Combinator',
            'kind' => 'Accelerator',
            'stage_id' => 'stage_01TEST',
        ]);
        self::assertSame('Y Combinator', $created->name);

        $updated = $client->opportunities()->update('opp_01TEST', ['summary' => 'Apply Q3']);
        self::assertSame('Apply Q3', $updated->summary);

        self::assertSame('GET', $history[0]['request']->getMethod());
        self::assertSame('POST', $history[1]['request']->getMethod());
        self::assertSame('PATCH', $history[2]['request']->getMethod());
    }
}
