<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

use GladeHq\PhpCoerce\Configuration;

/**
 * @internal
 */
final class ComparisonCoercer
{
    private function __construct()
    {
    }

    private static function floatsAreEqual(float $a, float $b): bool
    {
        $epsilon = Configuration::getFloatEpsilon();

        return abs($a - $b) <= $epsilon * max(abs($a), abs($b), 1.0);
    }

    public static function equals(mixed $a, mixed $b): bool
    {
        // If both are the same type, use strict comparison (with epsilon for floats)
        if (gettype($a) === gettype($b)) {
            if (is_float($a) && is_float($b)) {
                return self::floatsAreEqual($a, $b);
            }

            return $a === $b;
        }

        // Try boolean coercion — only when at least one operand is a native bool
        if (is_bool($a) || is_bool($b)) {
            $boolA = BooleanCoercer::coerce($a);
            $boolB = BooleanCoercer::coerce($b);

            if ($boolA !== null && $boolB !== null) {
                return $boolA === $boolB;
            }
        }

        // Try numeric coercion
        $numA = NumericCoercer::toFloat($a);
        $numB = NumericCoercer::toFloat($b);

        if ($numA !== null && $numB !== null) {
            return self::floatsAreEqual($numA, $numB);
        }

        // Try string coercion
        $strA = StringCoercer::coerce($a);
        $strB = StringCoercer::coerce($b);

        if ($strA !== null && $strB !== null) {
            return $strA === $strB;
        }

        return false;
    }

    /**
     * @param list<mixed> $values
     */
    public static function isOneOf(mixed $value, array $values): bool
    {
        foreach ($values as $candidate) {
            if (self::equals($value, $candidate)) {
                return true;
            }
        }

        return false;
    }
}
