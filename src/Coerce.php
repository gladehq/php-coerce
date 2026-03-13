<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce;

use GladeHq\PhpCoerce\Coercers\ArrayCoercer;
use GladeHq\PhpCoerce\Coercers\BooleanCoercer;
use GladeHq\PhpCoerce\Coercers\ComparisonCoercer;
use GladeHq\PhpCoerce\Coercers\DateTimeCoercer;
use GladeHq\PhpCoerce\Coercers\EnumCoercer;
use GladeHq\PhpCoerce\Coercers\NumericCoercer;
use GladeHq\PhpCoerce\Coercers\StringCoercer;
use GladeHq\PhpCoerce\Detectors\BlankDetector;

final class Coerce
{
    private function __construct()
    {
    }

    // ── Configuration ──

    /**
     * @param array{
     *     number_format?: string,
     *     date_format?: string,
     *     truthy_values?: list<string>,
     *     falsy_values?: list<string>,
     *     float_epsilon?: float,
     * } $options
     */
    public static function configure(array $options): void
    {
        Configuration::configure($options);
    }

    public static function setNumberFormat(string $format): void
    {
        Configuration::setNumberFormat($format);
    }

    public static function setDateFormat(string $format): void
    {
        Configuration::setDateFormat($format);
    }

    public static function resetConfiguration(): void
    {
        Configuration::reset();
    }

    // ── Fluent Factory ──

    public static function from(mixed $value): CoerceValue
    {
        return new CoerceValue($value);
    }

    // ── Boolean ──

    public static function toBoolean(mixed $value): ?bool
    {
        return BooleanCoercer::coerce($value);
    }

    public static function isTruthy(mixed $value): bool
    {
        return BooleanCoercer::isTruthy($value);
    }

    public static function isFalsy(mixed $value): bool
    {
        return BooleanCoercer::isFalsy($value);
    }

    // ── Blank Detection ──

    public static function isBlank(mixed $value): bool
    {
        return BlankDetector::isBlank($value);
    }

    public static function isPresent(mixed $value): bool
    {
        return BlankDetector::isPresent($value);
    }

    public static function isEmail(mixed $value): bool
    {
        return BlankDetector::isEmail($value);
    }

    public static function isUrl(mixed $value): bool
    {
        return BlankDetector::isUrl($value);
    }

    // ── Numeric ──

    public static function toInteger(mixed $value): ?int
    {
        return NumericCoercer::toInteger($value);
    }

    public static function toFloat(mixed $value): ?float
    {
        return NumericCoercer::toFloat($value);
    }

    public static function toBcDecimal(mixed $value, int $scale = 10): ?string
    {
        return NumericCoercer::toBcDecimal($value, $scale);
    }

    public static function toPositiveInt(mixed $value): ?int
    {
        return NumericCoercer::toPositiveInt($value);
    }

    public static function toUnsignedInt(mixed $value): ?int
    {
        return NumericCoercer::toUnsignedInt($value);
    }

    public static function toPercent(mixed $value): ?float
    {
        return NumericCoercer::toPercent($value);
    }

    public static function toRoundedFloat(mixed $value, int $precision): ?float
    {
        return NumericCoercer::toRoundedFloat($value, $precision);
    }

    // ── String ──

    public static function toString(mixed $value): ?string
    {
        return StringCoercer::coerce($value);
    }

    public static function toStringOrEmpty(mixed $value): string
    {
        return StringCoercer::coerceOrEmpty($value);
    }

    // ── Array ──

    /**
     * @return array<int|string, mixed>|null
     */
    public static function toArray(mixed $value, ?string $separator = null): ?array
    {
        return ArrayCoercer::coerce($value, $separator);
    }

    // ── DateTime ──

    public static function toDateTime(mixed $value): ?\DateTimeImmutable
    {
        return DateTimeCoercer::coerce($value);
    }

    // ── Enum ──

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enumClass
     *
     * @return T|null
     */
    public static function toEnum(mixed $value, string $enumClass): ?\BackedEnum
    {
        return EnumCoercer::coerce($value, $enumClass);
    }

    /**
     * @param callable(mixed): mixed $fn
     *
     * @return array<int|string, mixed>|null
     */
    public static function coerceEach(mixed $value, callable $fn): ?array
    {
        return (new CoerceValue($value))->coerceEach($fn);
    }

    // ── Comparison ──

    public static function equals(mixed $a, mixed $b): bool
    {
        return ComparisonCoercer::equals($a, $b);
    }

    /**
     * @param list<mixed> $values
     */
    public static function isOneOf(mixed $value, array $values): bool
    {
        return ComparisonCoercer::isOneOf($value, $values);
    }
}
