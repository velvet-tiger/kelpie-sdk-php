<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\CrmList;
use Kelpie\Sdk\Models\ListMember;
use Kelpie\Sdk\Models\ListMembership;
use Kelpie\Sdk\Pagination\CursorPaginator;
use Kelpie\Sdk\Pagination\Page;
use Kelpie\Sdk\Support\DefinedFields;

/**
 * /v1/lists — typed collections of CRM records.
 *
 * Members live at /v1/lists/:id/members. A record's memberships are at
 * /v1/list-memberships?target_type=&target_id=.
 *
 * @extends AbstractResource<CrmList>
 */
final class Lists extends AbstractResource
{
    protected function path(): string
    {
        return 'lists';
    }

    protected function map(array $data): CrmList
    {
        return CrmList::fromArray($data);
    }

    /**
     * @return Page<CrmList>
     */
    public function listFiltered(
        ?string $q = null,
        ?string $targetType = null,
        ?int $limit = null,
        ?string $sort = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'q' => $q,
                'target_type' => $targetType,
                'limit' => $limit,
                'sort' => $sort,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }

    /**
     * @param array<string, mixed> $query
     * @return Page<ListMember>
     */
    public function members(string $listId, array $query = []): Page
    {
        return $this->http->list(
            $this->path() . '/' . rawurlencode($listId) . '/members',
            static fn (array $row): ListMember => ListMember::fromArray($row),
            $query,
        );
    }

    /**
     * @param array<string, mixed> $query
     * @return \Generator<int, ListMember>
     */
    public function paginateMembers(string $listId, array $query = []): \Generator
    {
        return CursorPaginator::iterate(
            fn (array $pageQuery): Page => $this->members($listId, $pageQuery),
            $query,
        );
    }

    /**
     * @param array{target_type: string, target_id: string} $body
     */
    public function addMember(string $listId, array $body, ?string $idempotencyKey = null): ListMember
    {
        return ListMember::fromArray(
            $this->http->post(
                $this->path() . '/' . rawurlencode($listId) . '/members',
                DefinedFields::of($body),
                $idempotencyKey,
            ),
        );
    }

    public function removeMember(string $listId, string $memberId): void
    {
        $this->http->delete(
            $this->path() . '/' . rawurlencode($listId) . '/members/' . rawurlencode($memberId),
        );
    }

    /**
     * Which lists hold this record. Answers 404 if the target does not exist.
     *
     * @return list<ListMembership>
     */
    public function membershipsFor(string $targetType, string $targetId): array
    {
        $page = $this->http->list(
            'list-memberships',
            static fn (array $row): ListMembership => ListMembership::fromArray($row),
            [
                'target_type' => $targetType,
                'target_id' => $targetId,
            ],
        );

        return $page->data;
    }
}
