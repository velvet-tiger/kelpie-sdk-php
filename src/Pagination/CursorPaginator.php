<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Pagination;

/**
 * Walks every page of a cursor list until next_cursor is null.
 */
final class CursorPaginator
{
    /**
     * @template T
     * @param callable(array<string, mixed>): Page<T> $fetchPage
     * @param array<string, mixed> $query
     * @return \Generator<int, T>
     */
    public static function iterate(callable $fetchPage, array $query = []): \Generator
    {
        $cursor = null;

        do {
            $pageQuery = $query;
            if ($cursor !== null) {
                $pageQuery['cursor'] = $cursor;
            }

            $page = $fetchPage($pageQuery);

            foreach ($page->data as $item) {
                yield $item;
            }

            $cursor = $page->hasMore() ? $page->nextCursor : null;
        } while ($cursor !== null);
    }
}
