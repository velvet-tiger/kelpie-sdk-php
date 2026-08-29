<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * "Which lists is this record on?" from GET /v1/list-memberships.
 */
final readonly class ListMembership
{
    public function __construct(
        public string $id,
        public string $listId,
        public string $listName,
        public string $listTargetType,
        public string $targetType,
        public string $targetId,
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
            listName: ModelHelpers::string($data, 'list_name'),
            listTargetType: ModelHelpers::string($data, 'list_target_type'),
            targetType: ModelHelpers::string($data, 'target_type'),
            targetId: ModelHelpers::string($data, 'target_id'),
            addedAt: ModelHelpers::string($data, 'added_at'),
        );
    }
}
