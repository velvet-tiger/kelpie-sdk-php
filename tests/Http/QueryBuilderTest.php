<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Http;

use Kelpie\Sdk\Http\QueryBuilder;
use PHPUnit\Framework\TestCase;

final class QueryBuilderTest extends TestCase
{
    public function testOmitsNullValues(): void
    {
        self::assertSame('q=alex', QueryBuilder::build(['q' => 'alex', 'cursor' => null]));
    }

    public function testRepeatsArrayValues(): void
    {
        $qs = QueryBuilder::build([
            'company_id' => ['com_1', 'com_2'],
            'limit' => 50,
        ]);

        self::assertSame('company_id=com_1&company_id=com_2&limit=50', $qs);
    }

    public function testEncodesBooleans(): void
    {
        self::assertSame('pinned=true', QueryBuilder::build(['pinned' => true]));
        self::assertSame('pinned=false', QueryBuilder::build(['pinned' => false]));
    }
}
