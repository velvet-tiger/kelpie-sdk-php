<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Exception;

/**
 * A failed Kelpie API response.
 *
 * Matches the { "error": { "code", "message", "details?" } } shape from api.md.
 */
final class ApiException extends \RuntimeException
{
    /**
     * @param list<array{field: string, message: string}> $details
     */
    public function __construct(
        private readonly int $statusCode,
        private readonly string $errorCode,
        string $message,
        private readonly array $details = [],
        private readonly ?int $retryAfter = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Stable machine code from the API (e.g. validation_failed).
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * @return list<array{field: string, message: string}>
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    /**
     * Seconds to wait before retrying, when the response was 429.
     */
    public function getRetryAfter(): ?int
    {
        return $this->retryAfter;
    }

    public function isRateLimited(): bool
    {
        return $this->statusCode === 429;
    }

    public function isNotFound(): bool
    {
        return $this->statusCode === 404;
    }

    public function isValidationFailed(): bool
    {
        return $this->statusCode === 422;
    }
}
