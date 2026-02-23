<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

/**
 * @internal
 */
final class EnumCoercer
{
    private function __construct()
    {
    }

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enumClass
     *
     * @return T|null
     */
    public static function coerce(mixed $value, string $enumClass): ?\BackedEnum
    {
        if ($value instanceof $enumClass) {
            return $value;
        }

        if ($value === null) {
            return null;
        }

        /** @phpstan-ignore function.alreadyNarrowedType */
        if (! is_a($enumClass, \BackedEnum::class, true)) {
            return null;
        }

        // Try direct match first
        $result = self::tryFrom($enumClass, $value);

        if ($result !== null) {
            return $result;
        }

        // Try cross-type coercion
        if (is_string($value) && is_numeric($value)) {
            // String "1" → try as int for int-backed enums
            if (str_contains($value, '.')) {
                return null;
            }

            $intValue = filter_var($value, FILTER_VALIDATE_INT);

            if ($intValue !== false) {
                return self::tryFrom($enumClass, $intValue);
            }
        }

        if (is_int($value)) {
            // Int 1 → try as string "1" for string-backed enums
            return self::tryFrom($enumClass, (string) $value);
        }

        return null;
    }

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enumClass
     *
     * @return T|null
     */
    private static function tryFrom(string $enumClass, mixed $value): ?\BackedEnum
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }

        try {
            return $enumClass::tryFrom($value);
        } catch (\TypeError) {
            return null;
        }
    }
}
