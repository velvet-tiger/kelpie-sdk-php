<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Opportunity;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/opportunities
 *
 * @extends AbstractResource<Opportunity>
 */
final class Opportunities extends AbstractResource
{
    protected function path(): string
    {
        return 'opportunities';
    }

    protected function map(array $data): Opportunity
    {
        return Opportunity::fromArray($data);
    }

    /**
     * @param list<string>|null $companyIds
     * @param list<string>|null $stageIds
     * @return Page<Opportunity>
     */
    public function listFiltered(
        ?string $q = null,
        ?string $kind = null,
        ?array $companyIds = null,
        ?array $stageIds = null,
        ?int $limit = null,
        ?string $sort = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'q' => $q,
                'kind' => $kind,
                'company_id' => $companyIds,
                'stage_id' => $stageIds,
                'limit' => $limit,
                'sort' => $sort,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }
}
