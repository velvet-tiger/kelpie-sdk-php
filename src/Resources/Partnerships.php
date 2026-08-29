<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Partnership;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/partnerships
 *
 * @extends AbstractResource<Partnership>
 */
final class Partnerships extends AbstractResource
{
    protected function path(): string
    {
        return 'partnerships';
    }

    protected function map(array $data): Partnership
    {
        return Partnership::fromArray($data);
    }

    /**
     * @param list<string>|null $companyIds
     * @param list<string>|null $stageIds
     * @param list<string>|null $personIds
     * @return Page<Partnership>
     */
    public function listFiltered(
        ?string $q = null,
        ?string $kind = null,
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
                'kind' => $kind,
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
