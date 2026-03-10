<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\ComparisonCoercer;
use GladeHq\PhpCoerce\Configuration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ComparisonCoercerTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }


    // ── equals ──

    #[Test]
    public function it_compares_same_types_strictly(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(42, 42));
        $this->assertTrue(ComparisonCoercer::equals('hello', 'hello'));
        $this->assertFalse(ComparisonCoercer::equals(42, 43));
    }

    #[Test]
    public function it_compares_booleans_semantically(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(true, 'yes'));
        $this->assertTrue(ComparisonCoercer::equals(false, 'no'));
        $this->assertTrue(ComparisonCoercer::equals(true, 1));
        $this->assertFalse(ComparisonCoercer::equals(true, 'no'));
    }

    #[Test]
    public function it_compares_numbers_semantically(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(42, '42'));
        $this->assertTrue(ComparisonCoercer::equals(3.14, '3.14'));
        $this->assertFalse(ComparisonCoercer::equals(42, '43'));
    }

    #[Test]
    public function it_compares_strings_semantically(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(42, '42'));
    }

    #[Test]
    public function it_returns_false_for_incompatible_types(): void
    {
        $this->assertFalse(ComparisonCoercer::equals([], 'hello'));
        $this->assertFalse(ComparisonCoercer::equals(new \stdClass(), 42));
    }

    // ── isOneOf ──

    #[Test]
    public function it_checks_if_value_is_one_of(): void
    {
        $this->assertTrue(ComparisonCoercer::isOneOf(42, [1, 42, 100]));
        $this->assertTrue(ComparisonCoercer::isOneOf('42', [1, 42, 100]));
        $this->assertFalse(ComparisonCoercer::isOneOf(99, [1, 42, 100]));
    }

    #[Test]
    public function is_one_of_with_boolean_values(): void
    {
        $this->assertTrue(ComparisonCoercer::isOneOf('yes', [true, false]));
    }

    #[Test]
    public function is_one_of_with_empty_array(): void
    {
        $this->assertFalse(ComparisonCoercer::isOneOf(42, []));
    }

    // ── Boolean false-positive regression tests ──

    #[Test]
    public function it_does_not_treat_string_1_and_string_true_as_equal(): void
    {
        $this->assertFalse(ComparisonCoercer::equals('1', 'true'));
    }

    #[Test]
    public function it_does_not_treat_string_0_and_string_false_as_equal(): void
    {
        $this->assertFalse(ComparisonCoercer::equals('0', 'false'));
    }

    #[Test]
    public function it_does_not_treat_string_1_and_string_yes_as_equal(): void
    {
        $this->assertFalse(ComparisonCoercer::equals('1', 'yes'));
    }

    #[Test]
    public function it_does_not_treat_int_0_and_string_no_as_equal(): void
    {
        $this->assertFalse(ComparisonCoercer::equals(0, 'no'));
    }

    #[Test]
    public function it_compares_null_to_null_as_equal(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(null, null));
    }

    // ── IEEE-754 float equality ──

    #[Test]
    public function ieee754_regression_point_one_plus_point_two_equals_point_three(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(0.1 + 0.2, 0.3));
    }

    #[Test]
    public function it_treats_one_third_times_three_as_equal_to_one(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(1 / 3 * 3, 1.0));
    }

    #[Test]
    public function it_distinguishes_clearly_different_floats(): void
    {
        $this->assertFalse(ComparisonCoercer::equals(0.1, 0.2));
    }

    #[Test]
    public function it_compares_same_float_values_as_equal(): void
    {
        $this->assertTrue(ComparisonCoercer::equals(1.0, 1.0));
    }

    #[Test]
    public function it_respects_custom_float_epsilon(): void
    {
        Configuration::setFloatEpsilon(0.01);
        $this->assertTrue(ComparisonCoercer::equals(1.0, 1.005));
        $this->assertFalse(ComparisonCoercer::equals(1.0, 1.02));
    }
}
