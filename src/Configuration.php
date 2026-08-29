<?php

declare(strict_types=1);

namespace Kelpie\Sdk;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;

/**
 * Connection settings for the Kelpie /v1 API.
 *
 * Pass the deployment origin without a trailing slash or /v1 suffix.
 * The SDK appends /v1 itself.
 */
final class Configuration
{
    public function __construct(
        public readonly string $baseUrl,
        public readonly string $apiKey,
        public readonly ?ClientInterface $httpClient = null,
        /** @var array<string, mixed> */
        public readonly array $guzzleOptions = [],
    ) {
    }

    public function apiBaseUrl(): string
    {
        return rtrim($this->baseUrl, '/') . '/v1';
    }

    public function createHttpClient(): ClientInterface
    {
        if ($this->httpClient !== null) {
            return $this->httpClient;
        }

        return new GuzzleClient(array_merge(
            [
                'base_uri' => $this->apiBaseUrl() . '/',
                'http_errors' => false,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Accept' => 'application/json',
                    'User-Agent' => 'kelpie-sdk-php/0.1.0',
                ],
            ],
            $this->guzzleOptions,
        ));
    }
}
