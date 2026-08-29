<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A Partnership from GET /v1/partnerships/:id.
 */
final readonly class Partnership
{
    /**
     * @param list<string> $personIds
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $companyId,
        public string $stageId,
        public string $kind,
        public ?string $nextTouchpoint,
        public ?string $ownerId,
        public string $goals,
        public string $successLooksLike,
        public array $personIds,
        public string $summary,
        public array $tags,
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
            companyId: ModelHelpers::string($data, 'company_id'),
            stageId: ModelHelpers::string($data, 'stage_id'),
            kind: ModelHelpers::string($data, 'kind'),
            nextTouchpoint: ModelHelpers::nullableString($data, 'next_touchpoint'),
            ownerId: ModelHelpers::nullableString($data, 'owner_id'),
            goals: ModelHelpers::string($data, 'goals'),
            successLooksLike: ModelHelpers::string($data, 'success_looks_like'),
            personIds: ModelHelpers::stringList($data, 'person_ids'),
            summary: ModelHelpers::string($data, 'summary'),
            tags: ModelHelpers::stringList($data, 'tags'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
