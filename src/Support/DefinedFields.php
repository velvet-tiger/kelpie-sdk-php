<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Support;

/**
 * Drops keys whose value is null when the caller used array_filter-style omission,
 * and keeps explicit nulls that clear nullable fields.
 *
 * Callers pass only the fields they intend to send. Keys that are absent from
 * the input array are never written. This mirrors definedFields() in @kelpie/schemas.
 */
final class DefinedFields
{
    /**
     * @param array<string, mixed> $fields
     * @return array<string, mixed>
     */
    public static function of(array $fields): array
    {
        // The input already omits unset keys; strip only PHP's undefined sentinel
        // if a caller packed the array with array_key_exists checks. Keep null.
        $out = [];
        foreach ($fields as $key => $value) {
            // Skip keys that are literally the string "undefined" is not a thing in PHP.
            // Callers build arrays with only the keys they want; this is a pass-through
            // that documents the contract and filters accidental empty-string keys.
            if ($key === '') {
                continue;
            }
            $out[$key] = $value;
        }

        return $out;
    }
}
