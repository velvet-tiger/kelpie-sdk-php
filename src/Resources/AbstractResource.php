<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Resources;

use Kelpie\Sdk\Http\HttpClient;
use Kelpie\Sdk\Pagination\CursorPaginator;
use Kelpie\Sdk\Pagination\Page;
use Kelpie\Sdk\Support\DefinedFields;

/**
 * Shared list / get / create / update / delete for one /v1 collection.
 *
 * @template T of object
 */
abstract class AbstractResource
{
    public function __construct(
        protected readonly HttpClient $http,
    ) {
    }

    abstract protected function path(): string;

    /**
     * @param array<string, mixed> $data
     * @return T
     */
    abstract protected function map(array $data): object;

    /**
     * @param array<string, mixed> $query
     * @return Page<T>
     */
    public function list(array $query = []): Page
    {
        return $this->http->list(
            $this->path(),
            fn (array $row) => $this->map($row),
            $query,
        );
    }

    /**
     * @return T
     */
    public function get(string $id): object
    {
        return $this->map($this->http->get($this->path() . '/' . rawurlencode($id)));
    }

    /**
     * @param array<string, mixed> $body
     * @return T
     */
    public function create(array $body, ?string $idempotencyKey = null): object
    {
        return $this->map(
            $this->http->post($this->path(), DefinedFields::of($body), $idempotencyKey),
        );
    }

    /**
     * Partial update. Send only the fields that change; null clears a nullable field.
     *
     * @param array<string, mixed> $body
     * @return T
     */
    public function update(string $id, array $body): object
    {
        return $this->map(
            $this->http->patch(
                $this->path() . '/' . rawurlencode($id),
                DefinedFields::of($body),
            ),
        );
    }

    public function delete(string $id): void
    {
        $this->http->delete($this->path() . '/' . rawurlencode($id));
    }

    /**
     * Yield every record across cursor pages.
     *
     * @param array<string, mixed> $query
     * @return \Generator<int, T>
     */
    public function paginate(array $query = []): \Generator
    {
        return CursorPaginator::iterate(
            fn (array $pageQuery): Page => $this->list($pageQuery),
            $query,
        );
    }
}
