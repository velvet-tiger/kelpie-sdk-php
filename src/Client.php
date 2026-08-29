<?php

declare(strict_types=1);

namespace Kelpie\Sdk;

use Kelpie\Sdk\Http\HttpClient;
use Kelpie\Sdk\Resources\Companies;
use Kelpie\Sdk\Resources\Deals;
use Kelpie\Sdk\Resources\Lists;
use Kelpie\Sdk\Resources\Opportunities;
use Kelpie\Sdk\Resources\Partnerships;
use Kelpie\Sdk\Resources\People;
use Kelpie\Sdk\Resources\Positions;

/**
 * Entry point for the Kelpie CRM /v1 API.
 *
 * ```php
 * $client = new Client(new Configuration(
 *     baseUrl: 'https://kelpie.example.com',
 *     apiKey: getenv('KELPIE_API_KEY') ?: '',
 * ));
 *
 * $person = $client->people()->create(['name' => 'Alex Rivera']);
 * ```
 */
final class Client
{
    private readonly HttpClient $http;
    private ?People $people = null;
    private ?Companies $companies = null;
    private ?Positions $positions = null;
    private ?Deals $deals = null;
    private ?Partnerships $partnerships = null;
    private ?Opportunities $opportunities = null;
    private ?Lists $lists = null;

    public function __construct(
        private readonly Configuration $configuration,
    ) {
        $this->http = new HttpClient($configuration->createHttpClient());
    }

    public function configuration(): Configuration
    {
        return $this->configuration;
    }

    public function people(): People
    {
        return $this->people ??= new People($this->http);
    }

    public function companies(): Companies
    {
        return $this->companies ??= new Companies($this->http);
    }

    public function positions(): Positions
    {
        return $this->positions ??= new Positions($this->http);
    }

    public function deals(): Deals
    {
        return $this->deals ??= new Deals($this->http);
    }

    public function partnerships(): Partnerships
    {
        return $this->partnerships ??= new Partnerships($this->http);
    }

    public function opportunities(): Opportunities
    {
        return $this->opportunities ??= new Opportunities($this->http);
    }

    public function lists(): Lists
    {
        return $this->lists ??= new Lists($this->http);
    }
}
