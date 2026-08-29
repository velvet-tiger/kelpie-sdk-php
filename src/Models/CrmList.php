<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A typed record list from GET /v1/lists/:id.
 *
 * Named CrmList so it does not collide with PHP's list() or generic "list" naming.
 * target_type is fixed at creation and is not editable.
 */
final readonly class CrmList
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $description,
        public string $targetType,
        public int $memberCount,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: ModelHelpers::string($data, 'id'),
            name: ModelHelpers::string($data, 'name'),
            description: ModelHelpers::nullableString($data, 'description'),
            targetType: ModelHelpers::string($data, 'target_type'),
            memberCount: ModelHelpers::int($data, 'member_count'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
