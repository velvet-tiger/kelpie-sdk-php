<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Models\Person;
use Kelpie\Sdk\Pagination\Page;

/**
 * /v1/people
 *
 * @extends AbstractResource<Person>
 */
final class People extends AbstractResource
{
    protected function path(): string
    {
        return 'people';
    }

    protected function map(array $data): Person
    {
        return Person::fromArray($data);
    }

    /**
     * @param list<string>|null $companyIds
     * @return Page<Person>
     */
    public function listFiltered(
        ?string $q = null,
        ?array $companyIds = null,
        ?int $limit = null,
        ?string $sort = null,
        ?string $cursor = null,
    ): Page {
        return $this->list(array_filter(
            [
                'q' => $q,
                'company_id' => $companyIds,
                'limit' => $limit,
                'sort' => $sort,
                'cursor' => $cursor,
            ],
            static fn (mixed $v): bool => $v !== null,
        ));
    }

    /**
     * The person whose email matches exactly, ignoring case, or null.
     *
     * The API has no email filter, so this searches with `?q=` and then
     * keeps only an exact match. `q` also matches names and summaries, and
     * email is unique per workspace, so at most one record can match.
     */
    public function findByEmail(string $email): ?Person
    {
        $needle = mb_strtolower(trim($email));
        if ($needle === '') {
            return null;
        }

        foreach ($this->paginate(['q' => $needle, 'limit' => 100]) as $person) {
            if ($person->email !== null && mb_strtolower($person->email) === $needle) {
                return $person;
            }
        }

        return null;
    }
}
