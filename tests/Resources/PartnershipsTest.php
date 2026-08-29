<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;

final class PartnershipsTest extends TestCase
{
    public function testListAndGet(): void
    {
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::partnershipWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::partnershipWire()),
        ]);

        $page = $client->partnerships()->listFiltered(kind: 'Co-marketing');
        self::assertSame('prt_01TEST', $page->data[0]->id);
        self::assertSame('Co-marketing', $page->data[0]->kind);
        self::assertSame('', $page->data[0]->successLooksLike);

        $got = $client->partnerships()->get('prt_01TEST');
        self::assertSame('Acme co-marketing', $got->name);
        self::assertSame('com_01TEST', $got->companyId);
    }
}
