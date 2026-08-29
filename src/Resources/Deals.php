<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Deal;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/deals
 *
 * @extends AbstractResource<Deal>
 */
final class Deals extends AbstractResource
{
    protected function path(): string
    {
        return 'deals';
    }

    protected function map(array $data): Deal
    {
        return Deal::fromArray($data);
    }

    /**
     * @param list<string>|null $companyIds
     * @param list<string>|null $stageIds
     * @param list<string>|null $personIds
     * @return Page<Deal>
     */
    public function listFiltered(
        ?string $q = null,
        ?array $companyIds = null,
        ?array $stageIds = null,
        ?array $personIds = null,
        ?int $limit = null,
        ?string $sort = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'q' => $q,
                'company_id' => $companyIds,
                'stage_id' => $stageIds,
                'person_id' => $personIds,
                'limit' => $limit,
                'sort' => $sort,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }
}
