<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Detectors;

/**
 * @internal
 */
final class BlankDetector
{
    private function __construct()
    {
    }

    public static function isBlank(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }

        if (is_string($value)) {
            return trim($value) === '';
        }

        if (is_array($value)) {
            return $value === [];
        }

        return false;
    }

    public static function isPresent(mixed $value): bool
    {
        return ! self::isBlank($value);
    }

    public static function isEmail(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        return (bool) filter_var($value, FILTER_VALIDATE_EMAIL);
    }

    public static function isUrl(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        return (bool) filter_var($value, FILTER_VALIDATE_URL);
    }
}
