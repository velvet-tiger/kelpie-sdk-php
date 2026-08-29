<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * An Opportunity from GET /v1/opportunities/:id.
 *
 * Not a Salesforce-style alias for Deal — grants, accelerators, tenders, press, speaking.
 */
final readonly class Opportunity
{
    /**
     * @param list<string> $personIds
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $kind,
        public string $stageId,
        public ?string $companyId,
        public ?string $ownerId,
        public ?string $expectedClose,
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
            kind: ModelHelpers::string($data, 'kind'),
            stageId: ModelHelpers::string($data, 'stage_id'),
            companyId: ModelHelpers::nullableString($data, 'company_id'),
            ownerId: ModelHelpers::nullableString($data, 'owner_id'),
            expectedClose: ModelHelpers::nullableString($data, 'expected_close'),
            personIds: ModelHelpers::stringList($data, 'person_ids'),
            summary: ModelHelpers::string($data, 'summary'),
            tags: ModelHelpers::stringList($data, 'tags'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
