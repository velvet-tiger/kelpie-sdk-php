<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Pagination;

/**
 * One page of a cursor-paginated list: { "data": [...], "next_cursor": "..." }.
 *
 * @template T
 */
final class Page
{
    /**
     * @param list<T> $data
     */
    public function __construct(
        public readonly array $data,
        public readonly ?string $nextCursor,
    ) {
    }

    public function hasMore(): bool
    {
        return $this->nextCursor !== null && $this->nextCursor !== '';
    }
}
