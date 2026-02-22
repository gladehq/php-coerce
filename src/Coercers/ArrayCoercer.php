<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

/**
 * @internal
 */
final class ArrayCoercer
{
    private function __construct()
    {
    }

    /**
     * @return array<int|string, mixed>|null
     */
    public static function coerce(mixed $value, ?string $separator = null): ?array
    {
        if (is_array($value)) {
            /** @var array<int|string, mixed> $value */
            return $value;
        }

        if ($value === null) {
            return null;
        }

        if ($value instanceof \Traversable) {
            /** @var array<int|string, mixed> */
            return iterator_to_array($value);
        }

        if (is_string($value)) {
            // Try JSON first
            $jsonResult = self::tryJson($value);

            if ($jsonResult !== null) {
                return $jsonResult;
            }

            // Try separator splitting
            if ($separator !== null && $separator !== '') {
                return self::splitBySeparator($value, $separator);
            }

            // Scalar string with no separator — wrap in array
            return [$value];
        }

        if (is_int($value) || is_float($value) || is_bool($value)) {
            return [$value];
        }

        return null;
    }

    /**
     * @return array<mixed>|null
     */
    private static function tryJson(string $value): ?array
    {
        $trimmed = trim($value);

        if ($trimmed === '' || ($trimmed[0] !== '[' && $trimmed[0] !== '{')) {
            return null;
        }

        try {
            $decoded = json_decode($trimmed, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        if (! is_array($decoded)) {
            return null;
        }

        return $decoded;
    }

    /**
     * @param non-empty-string $separator
     *
     * @return list<string>
     */
    private static function splitBySeparator(string $value, string $separator): array
    {
        $parts = explode($separator, $value);

        return array_map('trim', $parts);
    }
}
