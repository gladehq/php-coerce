<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

use GladeHq\PhpCoerce\Configuration;

/**
 * @internal
 */
final class NumericCoercer
{
    private function __construct()
    {
    }

    public static function toInteger(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return null;
        }

        if (is_bool($value)) {
            return null;
        }

        if (is_string($value)) {
            $normalized = self::normalizeNumericString($value);

            if ($normalized === null) {
                return null;
            }

            if (str_contains($normalized, '.') || stripos($normalized, 'e') !== false) {
                return null;
            }

            if ($normalized === '') {
                return null;
            }

            $int = filter_var($normalized, FILTER_VALIDATE_INT);

            if ($int === false) {
                return null;
            }

            return $int;
        }

        return null;
    }

    public static function toFloat(mixed $value): ?float
    {
        if (is_float($value)) {
            if (is_nan($value)) {
                return null;
            }

            return $value;
        }

        if (is_int($value)) {
            return (float) $value;
        }

        if (is_bool($value)) {
            return null;
        }

        if (is_string($value)) {
            $normalized = self::normalizeNumericString($value);

            if ($normalized === null || $normalized === '') {
                return null;
            }

            if (! is_numeric($normalized)) {
                return null;
            }

            return (float) $normalized;
        }

        return null;
    }

    public static function toBcDecimal(mixed $value, int $scale = 10): ?string
    {
        if ($scale < 0) {
            throw new \InvalidArgumentException('Scale must be >= 0.');
        }
        $float = self::toFloat($value);
        if ($float === null || is_infinite($float)) {
            return null;
        }

        return number_format($float, $scale, '.', '');
    }

    public static function toPositiveInt(mixed $value): ?int
    {
        $int = self::toInteger($value);

        return ($int !== null && $int > 0) ? $int : null;
    }

    public static function toUnsignedInt(mixed $value): ?int
    {
        $int = self::toInteger($value);

        return ($int !== null && $int >= 0) ? $int : null;
    }

    public static function toPercent(mixed $value): ?float
    {
        if (is_string($value)) {
            $trimmed = trim($value);
            if (str_ends_with($trimmed, '%')) {
                $float = self::toFloat(substr($trimmed, 0, -1));

                return $float !== null ? $float / 100.0 : null;
            }
        }
        $float = self::toFloat($value);
        if ($float === null) {
            return null;
        }

        return ($float >= -1.0 && $float <= 1.0) ? $float : $float / 100.0;
    }

    public static function toRoundedFloat(mixed $value, int $precision): ?float
    {
        $float = self::toFloat($value);

        return $float !== null ? round($float, $precision) : null;
    }

    private static function normalizeNumericString(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $format = Configuration::getNumberFormat();

        return match ($format) {
            'us' => self::normalizeUs($value),
            'eu' => self::normalizeEu($value),
            default => self::normalizeAuto($value),
        };
    }

    private static function normalizeUs(string $value): ?string
    {
        // US: 1,234,567.89 — comma is thousands, dot is decimal
        $cleaned = str_replace(',', '', $value);

        return self::isValidNormalized($cleaned) ? $cleaned : null;
    }

    private static function normalizeEu(string $value): ?string
    {
        // EU: 1.234.567,89 — dot is thousands, comma is decimal
        $cleaned = str_replace('.', '', $value);
        $cleaned = str_replace(',', '.', $cleaned);

        return self::isValidNormalized($cleaned) ? $cleaned : null;
    }

    private static function normalizeAuto(string $value): ?string
    {
        // No separators — return as-is
        $hasComma = str_contains($value, ',');
        $hasDot = str_contains($value, '.');

        if (! $hasComma && ! $hasDot) {
            return self::isValidNormalized($value) ? $value : null;
        }

        // Only dots — could be decimal or thousands
        if (! $hasComma) {
            $dotCount = substr_count($value, '.');

            if ($dotCount === 1) {
                // 1234.56 — treat dot as decimal
                return self::isValidNormalized($value) ? $value : null;
            }

            // Multiple dots — treat as thousands separator (EU-style: 1.234.567)
            $cleaned = str_replace('.', '', $value);

            return self::isValidNormalized($cleaned) ? $cleaned : null;
        }

        // Only commas — could be decimal or thousands
        if (! $hasDot) {
            $commaCount = substr_count($value, ',');

            if ($commaCount === 1) {
                // Could be "1,234" (US thousands) or "1,5" (EU decimal)
                // Last-separator-wins: treat as decimal
                $cleaned = str_replace(',', '.', $value);

                return self::isValidNormalized($cleaned) ? $cleaned : null;
            }

            // Multiple commas — treat as thousands separator (US-style: 1,234,567)
            $cleaned = str_replace(',', '', $value);

            return self::isValidNormalized($cleaned) ? $cleaned : null;
        }

        // Both comma and dot — last separator is decimal
        $lastComma = strrpos($value, ',');
        $lastDot = strrpos($value, '.');

        /** @var int $lastComma */
        /** @var int $lastDot */
        if ($lastComma > $lastDot) {
            // EU: 1.234,56
            $cleaned = str_replace('.', '', $value);
            $cleaned = str_replace(',', '.', $cleaned);
        } else {
            // US: 1,234.56
            $cleaned = str_replace(',', '', $value);
        }

        return self::isValidNormalized($cleaned) ? $cleaned : null;
    }

    private static function isValidNormalized(string $value): bool
    {
        // Allow optional leading sign, digits/decimal point, and scientific notation
        return preg_match('/^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/', $value) === 1;
    }
}
