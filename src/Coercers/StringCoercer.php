<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

/**
 * @internal
 */
final class StringCoercer
{
    private function __construct()
    {
    }

    public static function coerce(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value instanceof \Stringable) {
            return (string) $value;
        }

        return null;
    }

    public static function coerceOrEmpty(mixed $value): string
    {
        return self::coerce($value) ?? '';
    }
}
