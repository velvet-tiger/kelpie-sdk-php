<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A Company from GET /v1/companies/:id.
 */
final readonly class Company
{
    /**
     * @param list<string> $techStack
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $name,
        public ?string $domain,
        public ?string $industry,
        public string $description,
        public string $stage,
        /** Null until somebody gives a band. */
        public ?string $sizeBand,
        public ?string $hq,
        public ?string $website,
        public string $accountType,
        public string $icpFit,
        public array $techStack,
        public string $summary,
        public array $tags,
        public bool $isOwn,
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
            domain: ModelHelpers::nullableString($data, 'domain'),
            industry: ModelHelpers::nullableString($data, 'industry'),
            description: ModelHelpers::string($data, 'description'),
            stage: ModelHelpers::string($data, 'stage'),
            sizeBand: ModelHelpers::nullableString($data, 'size_band'),
            hq: ModelHelpers::nullableString($data, 'hq'),
            website: ModelHelpers::nullableString($data, 'website'),
            accountType: ModelHelpers::string($data, 'account_type'),
            icpFit: ModelHelpers::string($data, 'icp_fit'),
            techStack: ModelHelpers::stringList($data, 'tech_stack'),
            summary: ModelHelpers::string($data, 'summary'),
            tags: ModelHelpers::stringList($data, 'tags'),
            isOwn: ModelHelpers::bool($data, 'is_own'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
