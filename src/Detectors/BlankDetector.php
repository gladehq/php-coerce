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
}
