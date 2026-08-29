<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A Deal from GET /v1/deals/:id.
 *
 * Money is integer cents plus a currency code. No floats.
 */
final readonly class Deal
{
    /**
     * @param list<string> $personIds
     * @param list<string> $competitors
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $companyId,
        public string $stageId,
        public ?int $valueCents,
        public ?string $currency,
        public ?string $ownerId,
        public ?string $expectedClose,
        public array $personIds,
        public array $competitors,
        public string $risks,
        public string $whyWin,
        public string $summary,
        public array $tags,
        public ?string $externalId,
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
            valueCents: ModelHelpers::nullableInt($data, 'value_cents'),
            currency: ModelHelpers::nullableString($data, 'currency'),
            ownerId: ModelHelpers::nullableString($data, 'owner_id'),
            expectedClose: ModelHelpers::nullableString($data, 'expected_close'),
            personIds: ModelHelpers::stringList($data, 'person_ids'),
            competitors: ModelHelpers::stringList($data, 'competitors'),
            risks: ModelHelpers::string($data, 'risks'),
            whyWin: ModelHelpers::string($data, 'why_win'),
            summary: ModelHelpers::string($data, 'summary'),
            tags: ModelHelpers::stringList($data, 'tags'),
            externalId: ModelHelpers::nullableString($data, 'external_id'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
