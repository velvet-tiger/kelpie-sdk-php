<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Position;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/positions — Person↔Company links that hold the job title.
 *
 * @extends AbstractResource<Position>
 */
final class Positions extends AbstractResource
{
    protected function path(): string
    {
        return 'positions';
    }

    protected function map(array $data): Position
    {
        return Position::fromArray($data);
    }

    /**
     * @param list<string>|null $personIds
     * @param list<string>|null $companyIds
     * @return Page<Position>
     */
    public function listFiltered(
        ?array $personIds = null,
        ?array $companyIds = null,
        ?int $limit = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'person_id' => $personIds,
                'company_id' => $companyIds,
                'limit' => $limit,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }
}
