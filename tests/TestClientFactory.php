<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Kelpie\Sdk\Client;
use Kelpie\Sdk\Configuration;
use Psr\Http\Message\RequestInterface;

/**
 * Builds a Client backed by a Guzzle MockHandler and records requests.
 */
final class TestClientFactory
{
    /**
     * @param list<Response|\Throwable> $responses
     * @param array<int, array{request: RequestInterface, options: array<string, mixed>}> $history
     * @param-out array<int, array{request: RequestInterface, options: array<string, mixed>}> $history
     */
    public static function make(array $responses, array &$history = []): Client
    {
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));

        $guzzle = new GuzzleClient([
            'handler' => $stack,
            'base_uri' => 'https://kelpie.test/v1/',
            'http_errors' => false,
            'headers' => [
                'Authorization' => 'Bearer kp_live_test',
                'Accept' => 'application/json',
            ],
        ]);

        return new Client(new Configuration(
            baseUrl: 'https://kelpie.test',
            apiKey: 'kp_live_test',
            httpClient: $guzzle,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public static function personWire(string $id = 'per_01TEST', string $name = 'Alex Rivera'): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'email' => 'alex@example.com',
            'phones' => [],
            'social_profiles' => [],
            'timezone' => null,
            'location' => null,
            'preferred_channel' => 'email',
            'influence' => 'influencer',
            'relationship' => 'warm',
            'summary' => '',
            'tags' => [],
            'last_contacted_at' => null,
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function companyWire(
        string $id = 'com_01TEST',
        string $name = 'Acme',
        ?string $sizeBand = null,
    ): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'domain' => 'acme.test',
            'industry' => null,
            'description' => '',
            'stage' => 'startup',
            'size_band' => $sizeBand,
            'hq' => null,
            'website' => null,
            'account_type' => 'prospect',
            'icp_fit' => 'unknown',
            'tech_stack' => [],
            'summary' => '',
            'tags' => [],
            'is_own' => false,
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function dealWire(string $id = 'deal_01TEST'): array
    {
        return [
            'id' => $id,
            'name' => 'Acme renewal',
            'company_id' => 'com_01TEST',
            'stage_id' => 'stage_01TEST',
            'value_cents' => 10000,
            'currency' => 'USD',
            'owner_id' => null,
            'expected_close' => null,
            'person_ids' => [],
            'competitors' => [],
            'risks' => '',
            'why_win' => '',
            'summary' => '',
            'tags' => [],
            'external_id' => null,
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function partnershipWire(string $id = 'prt_01TEST'): array
    {
        return [
            'id' => $id,
            'name' => 'Acme co-marketing',
            'company_id' => 'com_01TEST',
            'stage_id' => 'stage_01TEST',
            'kind' => 'Co-marketing',
            'next_touchpoint' => null,
            'owner_id' => null,
            'goals' => '',
            'success_looks_like' => '',
            'person_ids' => [],
            'summary' => '',
            'tags' => [],
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function opportunityWire(string $id = 'opp_01TEST'): array
    {
        return [
            'id' => $id,
            'name' => 'Y Combinator',
            'kind' => 'Accelerator',
            'stage_id' => 'stage_01TEST',
            'company_id' => null,
            'owner_id' => null,
            'expected_close' => null,
            'person_ids' => [],
            'summary' => '',
            'tags' => [],
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function positionWire(string $id = 'pos_01TEST'): array
    {
        return [
            'id' => $id,
            'person_id' => 'per_01TEST',
            'company_id' => 'com_01TEST',
            'title' => 'CTO',
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function listWire(string $id = 'list_01TEST'): array
    {
        return [
            'id' => $id,
            'name' => 'VIP contacts',
            'description' => null,
            'target_type' => 'person',
            'member_count' => 1,
            'created_at' => '2026-08-02T01:00:00.000Z',
            'updated_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function listMemberWire(string $id = 'lmem_01TEST'): array
    {
        return [
            'id' => $id,
            'list_id' => 'list_01TEST',
            'target_type' => 'person',
            'target_id' => 'per_01TEST',
            'target_name' => 'Alex Rivera',
            'added_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function listMembershipWire(string $id = 'lmem_01TEST'): array
    {
        return [
            'id' => $id,
            'list_id' => 'list_01TEST',
            'list_name' => 'VIP contacts',
            'list_target_type' => 'person',
            'target_type' => 'person',
            'target_id' => 'per_01TEST',
            'added_at' => '2026-08-02T01:00:00.000Z',
        ];
    }

    public static function jsonResponse(mixed $body, int $status = 200): Response
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode($body, JSON_THROW_ON_ERROR),
        );
    }
}
