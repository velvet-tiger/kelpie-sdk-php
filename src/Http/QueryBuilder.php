<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Http;

/**
 * Builds query strings that honour Kelpie's repeated-id filter rule.
 *
 * An array value becomes multiple parameters with the same name:
 * company_id=[com_1, com_2] → company_id=com_1&company_id=com_2
 * Null and undefined keys are omitted.
 */
final class QueryBuilder
{
    /**
     * @param array<string, mixed> $query
     */
    public static function build(array $query): string
    {
        $parts = [];

        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }

            if (is_array($value)) {
                /** @var list<mixed> $value */
                foreach ($value as $item) {
                    if ($item === null) {
                        continue;
                    }
                    $parts[] = rawurlencode((string) $key) . '=' . rawurlencode(self::stringify($item));
                }
                continue;
            }

            if (is_bool($value)) {
                $parts[] = rawurlencode((string) $key) . '=' . ($value ? 'true' : 'false');
                continue;
            }

            $parts[] = rawurlencode((string) $key) . '=' . rawurlencode(self::stringify($value));
        }

        return implode('&', $parts);
    }

    private static function stringify(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        throw new \InvalidArgumentException('Query values must be scalar or arrays of scalars');
    }
}
