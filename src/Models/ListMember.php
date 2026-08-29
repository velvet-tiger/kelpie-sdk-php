<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A member of a list from GET /v1/lists/:id/members.
 *
 * Membership carries no state of its own — add or remove is the only edit.
 */
final readonly class ListMember
{
    public function __construct(
        public string $id,
        public string $listId,
        public string $targetType,
        public string $targetId,
        public ?string $targetName,
        public string $addedAt,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: ModelHelpers::string($data, 'id'),
            listId: ModelHelpers::string($data, 'list_id'),
            targetType: ModelHelpers::string($data, 'target_type'),
            targetId: ModelHelpers::string($data, 'target_id'),
            targetName: ModelHelpers::nullableString($data, 'target_name'),
            addedAt: ModelHelpers::string($data, 'added_at'),
        );
    }
}
