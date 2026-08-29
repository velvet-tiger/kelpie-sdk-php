<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A Position from GET /v1/positions/:id — the Person↔Company link that holds the job title.
 *
 * Only the title is updatable. Re-pointing a link is a delete and a create.
 */
final readonly class Position
{
    public function __construct(
        public string $id,
        public string $personId,
        public string $companyId,
        public string $title,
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
            personId: ModelHelpers::string($data, 'person_id'),
            companyId: ModelHelpers::string($data, 'company_id'),
            title: ModelHelpers::string($data, 'title'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }
}
