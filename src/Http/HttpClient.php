<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Http;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Kelpie\Sdk\Exception\ApiException;
use Kelpie\Sdk\Pagination\Page;
use Psr\Http\Message\ResponseInterface;

/**
 * Thin wrapper over Guzzle that speaks Kelpie's /v1 wire conventions.
 */
final class HttpClient
{
    public function __construct(
        private readonly ClientInterface $client,
    ) {
    }

    /**
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     */
    public function get(string $path, array $query = []): array
    {
        return $this->requestJson('GET', $path, query: $query);
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function post(string $path, array $body, ?string $idempotencyKey = null): array
    {
        $headers = [];
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }

        return $this->requestJson('POST', $path, body: $body, headers: $headers);
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function patch(string $path, array $body): array
    {
        return $this->requestJson('PATCH', $path, body: $body);
    }

    public function delete(string $path): void
    {
        $this->request('DELETE', $path);
    }

    /**
     * @template T
     * @param callable(array<string, mixed>): T $mapItem
     * @param array<string, mixed> $query
     * @return Page<T>
     */
    public function list(string $path, callable $mapItem, array $query = []): Page
    {
        $payload = $this->get($path, $query);

        if (!isset($payload['data']) || !is_array($payload['data'])) {
            throw new \UnexpectedValueException('Expected a list envelope with a "data" array');
        }

        $nextCursor = $payload['next_cursor'] ?? null;
        if ($nextCursor !== null && !is_string($nextCursor)) {
            throw new \UnexpectedValueException('Expected "next_cursor" to be a string or null');
        }

        $items = [];
        foreach ($payload['data'] as $row) {
            if (!is_array($row)) {
                throw new \UnexpectedValueException('Expected each list item to be an object');
            }
            /** @var array<string, mixed> $row */
            $items[] = $mapItem($row);
        }

        return new Page($items, $nextCursor);
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    private function requestJson(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        array $headers = [],
    ): array {
        $response = $this->request($method, $path, $query, $body, $headers);

        if ($response->getStatusCode() === 204) {
            return [];
        }

        $payload = $this->decodeJson($response);

        if (!is_array($payload)) {
            throw new \UnexpectedValueException('Expected a JSON object response');
        }

        /** @var array<string, mixed> $payload */
        return $payload;
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @param array<string, string> $headers
     */
    private function request(
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
        array $headers = [],
    ): ResponseInterface {
        $options = [
            'headers' => $headers,
        ];

        $queryString = QueryBuilder::build($query);
        $uri = ltrim($path, '/');
        if ($queryString !== '') {
            $uri .= '?' . $queryString;
        }

        if ($body !== null) {
            $options['headers']['Content-Type'] = 'application/json';
            $options['json'] = $body;
        }

        try {
            $response = $this->client->request($method, $uri, $options);
        } catch (GuzzleException $e) {
            throw new ApiException(
                0,
                'transport_error',
                'HTTP request failed: ' . $e->getMessage(),
                previous: $e,
            );
        }

        $status = $response->getStatusCode();

        if ($status >= 200 && $status < 300) {
            return $response;
        }

        throw $this->toApiException($response);
    }

    private function toApiException(ResponseInterface $response): ApiException
    {
        $status = $response->getStatusCode();
        $payload = $this->decodeJson($response);

        $retryAfter = null;
        if ($response->hasHeader('Retry-After')) {
            $raw = $response->getHeaderLine('Retry-After');
            if (ctype_digit($raw)) {
                $retryAfter = (int) $raw;
            }
        }

        if (!is_array($payload) || !isset($payload['error']) || !is_array($payload['error'])) {
            return new ApiException(
                $status,
                'internal_error',
                sprintf('Unreadable error response (HTTP %d)', $status),
                retryAfter: $retryAfter,
            );
        }

        /** @var array<string, mixed> $error */
        $error = $payload['error'];
        $code = isset($error['code']) && is_string($error['code']) ? $error['code'] : 'internal_error';
        $message = isset($error['message']) && is_string($error['message'])
            ? $error['message']
            : sprintf('HTTP %d', $status);

        $details = [];
        if (isset($error['details']) && is_array($error['details'])) {
            foreach ($error['details'] as $detail) {
                if (
                    is_array($detail)
                    && isset($detail['field'], $detail['message'])
                    && is_string($detail['field'])
                    && is_string($detail['message'])
                ) {
                    $details[] = [
                        'field' => $detail['field'],
                        'message' => $detail['message'],
                    ];
                }
            }
        }

        return new ApiException($status, $code, $message, $details, $retryAfter);
    }

    private function decodeJson(ResponseInterface $response): mixed
    {
        $raw = (string) $response->getBody();
        if ($raw === '') {
            return null;
        }

        try {
            return json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
    }
}
