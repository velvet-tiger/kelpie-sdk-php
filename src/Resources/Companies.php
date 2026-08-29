<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Company;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/companies
 *
 * @extends AbstractResource<Company>
 */
final class Companies extends AbstractResource
{
    protected function path(): string
    {
        return 'companies';
    }

    protected function map(array $data): Company
    {
        return Company::fromArray($data);
    }

    /**
     * @param list<string>|null $personIds
     * @return Page<Company>
     */
    public function listFiltered(
        ?string $q = null,
        ?array $personIds = null,
        ?int $limit = null,
        ?string $sort = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'q' => $q,
                'person_id' => $personIds,
                'limit' => $limit,
                'sort' => $sort,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }
}
