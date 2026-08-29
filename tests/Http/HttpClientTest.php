<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Http;

use GuzzleHttp\Psr7\Response;
use Kelpie\Sdk\Exception\ApiException;
use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class HttpClientTest extends TestCase
{
    public function testSendsAuthorizationAndParsesError(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'error' => [
                    'code' => 'validation_failed',
                    'message' => 'email is required',
                    'details' => [
                        ['field' => 'email', 'message' => 'Missing required field'],
                    ],
                ],
            ], 422),
        ], $history);

        try {
            $client->people()->create(['name' => 'Alex']);
            self::fail('Expected ApiException');
        } catch (ApiException $e) {
            self::assertSame(422, $e->getStatusCode());
            self::assertSame('validation_failed', $e->getErrorCode());
            self::assertTrue($e->isValidationFailed());
            self::assertSame(
                [['field' => 'email', 'message' => 'Missing required field']],
                $e->getDetails(),
            );
        }

        /** @var RequestInterface $request */
        $request = $history[0]['request'];
        self::assertSame('Bearer kp_live_test', $request->getHeaderLine('Authorization'));
        self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
    }

    public function testRateLimitIncludesRetryAfter(): void
    {
        $client = TestClientFactory::make([
            new Response(
                429,
                [
                    'Content-Type' => 'application/json',
                    'Retry-After' => '30',
                ],
                json_encode([
                    'error' => ['code' => 'rate_limited', 'message' => 'Too many requests'],
                ], JSON_THROW_ON_ERROR),
            ),
        ]);

        try {
            $client->people()->list();
            self::fail('Expected ApiException');
        } catch (ApiException $e) {
            self::assertTrue($e->isRateLimited());
            self::assertSame(30, $e->getRetryAfter());
        }
    }

    public function testIdempotencyKeyHeaderOnCreate(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse(TestClientFactory::personWire()),
        ], $history);

        $client->people()->create(['name' => 'Alex'], 'idem-123');

        /** @var RequestInterface $request */
        $request = $history[0]['request'];
        self::assertSame('idem-123', $request->getHeaderLine('Idempotency-Key'));
    }

    public function testDeleteReturnsNoContent(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            new Response(204),
        ], $history);

        $client->people()->delete('per_01TEST');

        /** @var RequestInterface $request */
        $request = $history[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('/v1/people/per_01TEST', $request->getUri()->getPath());
    }
}
