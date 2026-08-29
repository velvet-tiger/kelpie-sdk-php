<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Models;

/**
 * A Person from GET /v1/people/:id.
 *
 * Job title is not here — it lives on Position.
 */
final readonly class Person
{
    /**
     * @param list<string> $phones
     * @param list<array{network: string, url: string}> $socialProfiles
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $name,
        public ?string $email,
        public array $phones,
        public array $socialProfiles,
        public ?string $timezone,
        public ?string $location,
        public string $preferredChannel,
        public string $influence,
        public string $relationship,
        public string $summary,
        public array $tags,
        public ?string $lastContactedAt,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: ModelHelpers::string($data, 'id'),
            name: ModelHelpers::string($data, 'name'),
            email: ModelHelpers::nullableString($data, 'email'),
            phones: ModelHelpers::stringList($data, 'phones'),
            socialProfiles: self::socialProfiles($data['social_profiles'] ?? []),
            timezone: ModelHelpers::nullableString($data, 'timezone'),
            location: ModelHelpers::nullableString($data, 'location'),
            preferredChannel: ModelHelpers::string($data, 'preferred_channel'),
            influence: ModelHelpers::string($data, 'influence'),
            relationship: ModelHelpers::string($data, 'relationship'),
            summary: ModelHelpers::string($data, 'summary'),
            tags: ModelHelpers::stringList($data, 'tags'),
            lastContactedAt: ModelHelpers::nullableString($data, 'last_contacted_at'),
            createdAt: ModelHelpers::string($data, 'created_at'),
            updatedAt: ModelHelpers::string($data, 'updated_at'),
        );
    }

    /**
     * @return list<array{network: string, url: string}>
     */
    private static function socialProfiles(mixed $value): array
    {
        if (!is_array($value)) {
            throw new \UnexpectedValueException('Expected social_profiles to be an array');
        }

        $out = [];
        foreach ($value as $item) {
            if (
                !is_array($item)
                || !isset($item['network'], $item['url'])
                || !is_string($item['network'])
                || !is_string($item['url'])
            ) {
                throw new \UnexpectedValueException('Expected social_profiles items with network and url');
            }
            $out[] = ['network' => $item['network'], 'url' => $item['url']];
        }

        return $out;
    }
}
