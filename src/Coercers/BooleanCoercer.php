<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

use GladeHq\PhpCoerce\Configuration;

/**
 * @internal
 */
final class BooleanCoercer
{
    private function __construct()
    {
    }

    public static function coerce(mixed $value): ?bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            if ($value === 1) {
                return true;
            }

            if ($value === 0) {
                return false;
            }

            return null;
        }

        if (is_string($value)) {
            $lower = strtolower(trim($value));

            if (in_array($lower, Configuration::getTruthyValues(), true)) {
                return true;
            }

            if (in_array($lower, Configuration::getFalsyValues(), true)) {
                return false;
            }

            return null;
        }

        return null;
    }

    public static function isTruthy(mixed $value): bool
    {
        return self::coerce($value) === true;
    }

    public static function isFalsy(mixed $value): bool
    {
        return self::coerce($value) === false;
    }
}
