<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * Shared wire-field readers for model DTOs.
 *
 * @internal
 */
final class ModelHelpers
{
    /**
     * @param array<string, mixed> $data
     */
    public static function string(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value)) {
            throw new \UnexpectedValueException(sprintf('Expected string field "%s"', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function nullableString(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_string($value)) {
            throw new \UnexpectedValueException(sprintf('Expected string|null field "%s"', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function bool(array $data, string $key): bool
    {
        $value = $data[$key] ?? null;
        if (!is_bool($value)) {
            throw new \UnexpectedValueException(sprintf('Expected bool field "%s"', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function int(array $data, string $key): int
    {
        $value = $data[$key] ?? null;
        if (!is_int($value)) {
            throw new \UnexpectedValueException(sprintf('Expected int field "%s"', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function nullableInt(array $data, string $key): ?int
    {
        $value = $data[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_int($value)) {
            throw new \UnexpectedValueException(sprintf('Expected int|null field "%s"', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     * @return list<string>
     */
    public static function stringList(array $data, string $key): array
    {
        $value = $data[$key] ?? [];
        if (!is_array($value)) {
            throw new \UnexpectedValueException(sprintf('Expected array field "%s"', $key));
        }

        $out = [];
        foreach ($value as $item) {
            if (!is_string($item)) {
                throw new \UnexpectedValueException(sprintf('Expected string items in "%s"', $key));
            }
            $out[] = $item;
        }

        return $out;
    }
}
