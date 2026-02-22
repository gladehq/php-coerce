<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\NumericCoercer;
use GladeHq\PhpCoerce\Configuration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NumericCoercerTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    // ── toInteger ──

    #[Test]
    #[DataProvider('validIntegers')]
    public function it_coerces_to_integer(mixed $value, int $expected): void
    {
        $this->assertSame($expected, NumericCoercer::toInteger($value));
    }

    #[Test]
    #[DataProvider('invalidIntegers')]
    public function it_returns_null_for_non_integer_values(mixed $value): void
    {
        $this->assertNull(NumericCoercer::toInteger($value));
    }

    // ── toFloat ──

    #[Test]
    #[DataProvider('validFloats')]
    public function it_coerces_to_float(mixed $value, float $expected): void
    {
        $this->assertSame($expected, NumericCoercer::toFloat($value));
    }

    #[Test]
    #[DataProvider('invalidFloats')]
    public function it_returns_null_for_non_float_values(mixed $value): void
    {
        $this->assertNull(NumericCoercer::toFloat($value));
    }

    // ── Number format: US ──

    #[Test]
    public function it_parses_us_formatted_integers(): void
    {
        Configuration::setNumberFormat('us');

        $this->assertSame(1234567, NumericCoercer::toInteger('1,234,567'));
    }

    #[Test]
    public function it_parses_us_formatted_floats(): void
    {
        Configuration::setNumberFormat('us');

        $this->assertSame(1234.56, NumericCoercer::toFloat('1,234.56'));
    }

    // ── Number format: EU ──

    #[Test]
    public function it_parses_eu_formatted_integers(): void
    {
        Configuration::setNumberFormat('eu');

        $this->assertSame(1234567, NumericCoercer::toInteger('1.234.567'));
    }

    #[Test]
    public function it_parses_eu_formatted_floats(): void
    {
        Configuration::setNumberFormat('eu');

        $this->assertSame(1234.56, NumericCoercer::toFloat('1.234,56'));
    }

    // ── Auto-detection ──

    #[Test]
    public function auto_detects_us_format_with_both_separators(): void
    {
        $this->assertSame(1234.56, NumericCoercer::toFloat('1,234.56'));
    }

    #[Test]
    public function auto_detects_eu_format_with_both_separators(): void
    {
        $this->assertSame(1234.56, NumericCoercer::toFloat('1.234,56'));
    }

    #[Test]
    public function auto_treats_single_comma_as_decimal(): void
    {
        $this->assertSame(1.5, NumericCoercer::toFloat('1,5'));
    }

    #[Test]
    public function auto_treats_multiple_commas_as_thousands(): void
    {
        $this->assertSame(1234567.0, NumericCoercer::toFloat('1,234,567'));
    }

    #[Test]
    public function auto_treats_multiple_dots_as_thousands(): void
    {
        $this->assertSame(1234567, NumericCoercer::toInteger('1.234.567'));
    }

    #[Test]
    public function it_handles_negative_numbers(): void
    {
        $this->assertSame(-42, NumericCoercer::toInteger('-42'));
        $this->assertSame(-3.14, NumericCoercer::toFloat('-3.14'));
    }

    #[Test]
    public function it_handles_positive_sign(): void
    {
        $this->assertSame(42, NumericCoercer::toInteger('+42'));
        $this->assertSame(3.14, NumericCoercer::toFloat('+3.14'));
    }

    // ── Scientific notation ──

    #[Test]
    public function it_coerces_scientific_notation_to_float(): void
    {
        $this->assertSame(100000.0, NumericCoercer::toFloat('1e5'));
        $this->assertSame(0.0015, NumericCoercer::toFloat('1.5E-3'));
        $this->assertSame(25000000000.0, NumericCoercer::toFloat('2.5e10'));
    }

    #[Test]
    public function it_rejects_scientific_notation_for_integer(): void
    {
        $this->assertNull(NumericCoercer::toInteger('1e5'));
    }

    // ── Edge cases ──

    #[Test]
    public function it_returns_null_for_integer_overflow(): void
    {
        $this->assertNull(NumericCoercer::toInteger('9999999999999999999'));
    }

    #[Test]
    public function it_returns_null_for_string_inf_and_nan(): void
    {
        $this->assertNull(NumericCoercer::toFloat('INF'));
        $this->assertNull(NumericCoercer::toFloat('NaN'));
    }

    #[Test]
    public function it_passes_through_native_inf(): void
    {
        $this->assertSame(INF, NumericCoercer::toFloat(INF));
    }

    #[Test]
    public function it_returns_null_for_native_nan(): void
    {
        $this->assertNull(NumericCoercer::toFloat(NAN));
    }

    #[Test]
    public function it_rejects_leading_zeros_in_integer(): void
    {
        $this->assertNull(NumericCoercer::toInteger('007'));
    }

    #[Test]
    public function it_returns_null_for_whitespace_only_string(): void
    {
        $this->assertNull(NumericCoercer::toInteger('   '));
    }

    /**
     * @return iterable<string, array{mixed, int}>
     */
    public static function validIntegers(): iterable
    {
        yield 'int' => [42, 42];
        yield 'zero' => [0, 0];
        yield 'negative' => [-5, -5];
        yield 'string int' => ['42', 42];
        yield 'string zero' => ['0', 0];
        yield 'string negative' => ['-5', -5];
        yield 'string with whitespace' => [' 42 ', 42];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function invalidIntegers(): iterable
    {
        yield 'null' => [null];
        yield 'float value' => [42.9];
        yield 'string float' => ['42.9'];
        yield 'bool true' => [true];
        yield 'bool false' => [false];
        yield 'string abc' => ['abc'];
        yield 'empty string' => [''];
        yield 'array' => [[]];
        yield 'object' => [new \stdClass()];
    }

    /**
     * @return iterable<string, array{mixed, float}>
     */
    public static function validFloats(): iterable
    {
        yield 'float' => [3.14, 3.14];
        yield 'int to float' => [42, 42.0];
        yield 'string float' => ['3.14', 3.14];
        yield 'string int as float' => ['42', 42.0];
        yield 'zero' => [0, 0.0];
        yield 'string with whitespace' => [' 3.14 ', 3.14];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function invalidFloats(): iterable
    {
        yield 'null' => [null];
        yield 'bool true' => [true];
        yield 'bool false' => [false];
        yield 'string abc' => ['abc'];
        yield 'empty string' => [''];
        yield 'array' => [[]];
        yield 'object' => [new \stdClass()];
    }
}
