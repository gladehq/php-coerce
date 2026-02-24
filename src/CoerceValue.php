<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce;

use GladeHq\PhpCoerce\Coercers\ArrayCoercer;
use GladeHq\PhpCoerce\Coercers\BooleanCoercer;
use GladeHq\PhpCoerce\Coercers\DateTimeCoercer;
use GladeHq\PhpCoerce\Coercers\EnumCoercer;
use GladeHq\PhpCoerce\Coercers\NumericCoercer;
use GladeHq\PhpCoerce\Coercers\StringCoercer;
use GladeHq\PhpCoerce\Detectors\BlankDetector;

final class CoerceValue
{
    public function __construct(
        private readonly mixed $value,
    ) {
    }

    // ── Boolean ──

    public function toBoolean(): ?bool
    {
        return BooleanCoercer::coerce($this->value);
    }

    public function toBooleanOr(bool $default): bool
    {
        return BooleanCoercer::coerce($this->value) ?? $default;
    }

    public function isTruthy(): bool
    {
        return BooleanCoercer::isTruthy($this->value);
    }

    public function isFalsy(): bool
    {
        return BooleanCoercer::isFalsy($this->value);
    }

    // ── Numeric ──

    public function toInteger(): ?int
    {
        return NumericCoercer::toInteger($this->value);
    }

    public function toIntegerOr(int $default): int
    {
        return NumericCoercer::toInteger($this->value) ?? $default;
    }

    public function toFloat(): ?float
    {
        return NumericCoercer::toFloat($this->value);
    }

    public function toFloatOr(float $default): float
    {
        return NumericCoercer::toFloat($this->value) ?? $default;
    }

    // ── String ──

    public function toString(): ?string
    {
        return StringCoercer::coerce($this->value);
    }

    public function toStringOr(string $default): string
    {
        return StringCoercer::coerce($this->value) ?? $default;
    }

    public function toStringOrEmpty(): string
    {
        return StringCoercer::coerceOrEmpty($this->value);
    }

    // ── Array ──

    /**
     * @return array<int|string, mixed>|null
     */
    public function toArray(?string $separator = null): ?array
    {
        return ArrayCoercer::coerce($this->value, $separator);
    }

    /**
     * @param array<int|string, mixed> $default
     *
     * @return array<int|string, mixed>
     */
    public function toArrayOr(array $default, ?string $separator = null): array
    {
        return ArrayCoercer::coerce($this->value, $separator) ?? $default;
    }

    // ── DateTime ──

    public function toDateTime(): ?\DateTimeImmutable
    {
        return DateTimeCoercer::coerce($this->value);
    }

    public function toDateTimeOr(\DateTimeImmutable $default): \DateTimeImmutable
    {
        return DateTimeCoercer::coerce($this->value) ?? $default;
    }

    // ── Enum ──

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enumClass
     *
     * @return T|null
     */
    public function toEnum(string $enumClass): ?\BackedEnum
    {
        return EnumCoercer::coerce($this->value, $enumClass);
    }

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enumClass
     * @param T $default
     *
     * @return T
     */
    public function toEnumOr(string $enumClass, \BackedEnum $default): \BackedEnum
    {
        return EnumCoercer::coerce($this->value, $enumClass) ?? $default;
    }

    // ── Blank Detection ──

    public function isBlank(): bool
    {
        return BlankDetector::isBlank($this->value);
    }

    public function isPresent(): bool
    {
        return BlankDetector::isPresent($this->value);
    }
}
