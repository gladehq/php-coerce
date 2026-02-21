<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\BooleanCoercer;
use GladeHq\PhpCoerce\Configuration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BooleanCoercerTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    #[Test]
    #[DataProvider('truthyValues')]
    public function it_coerces_truthy_values_to_true(mixed $value): void
    {
        $this->assertTrue(BooleanCoercer::coerce($value));
    }

    #[Test]
    #[DataProvider('falsyValues')]
    public function it_coerces_falsy_values_to_false(mixed $value): void
    {
        $this->assertFalse(BooleanCoercer::coerce($value));
    }

    #[Test]
    #[DataProvider('nullValues')]
    public function it_returns_null_for_non_boolean_values(mixed $value): void
    {
        $this->assertNull(BooleanCoercer::coerce($value));
    }

    #[Test]
    public function is_truthy_returns_true_only_for_truthy(): void
    {
        $this->assertTrue(BooleanCoercer::isTruthy(true));
        $this->assertTrue(BooleanCoercer::isTruthy('yes'));
        $this->assertFalse(BooleanCoercer::isTruthy(false));
        $this->assertFalse(BooleanCoercer::isTruthy(null));
        $this->assertFalse(BooleanCoercer::isTruthy('abc'));
    }

    #[Test]
    public function is_falsy_returns_true_only_for_falsy(): void
    {
        $this->assertTrue(BooleanCoercer::isFalsy(false));
        $this->assertTrue(BooleanCoercer::isFalsy('no'));
        $this->assertFalse(BooleanCoercer::isFalsy(true));
        $this->assertFalse(BooleanCoercer::isFalsy(null));
        $this->assertFalse(BooleanCoercer::isFalsy('abc'));
    }

    #[Test]
    public function it_respects_custom_truthy_values(): void
    {
        Configuration::configure(['truthy_values' => ['true', '1', 'yes', 'on', 'si']]);
        $this->assertTrue(BooleanCoercer::coerce('si'));
    }

    #[Test]
    public function it_respects_custom_falsy_values(): void
    {
        Configuration::configure(['falsy_values' => ['false', '0', 'no', 'off', 'nein']]);
        $this->assertFalse(BooleanCoercer::coerce('nein'));
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function truthyValues(): iterable
    {
        yield 'bool true' => [true];
        yield 'int 1' => [1];
        yield 'string true' => ['true'];
        yield 'string TRUE' => ['TRUE'];
        yield 'string True' => ['True'];
        yield 'string 1' => ['1'];
        yield 'string yes' => ['yes'];
        yield 'string YES' => ['YES'];
        yield 'string on' => ['on'];
        yield 'string ON' => ['ON'];
        yield 'string with whitespace' => [' true '];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function falsyValues(): iterable
    {
        yield 'bool false' => [false];
        yield 'int 0' => [0];
        yield 'string false' => ['false'];
        yield 'string FALSE' => ['FALSE'];
        yield 'string 0' => ['0'];
        yield 'string no' => ['no'];
        yield 'string NO' => ['NO'];
        yield 'string off' => ['off'];
        yield 'string OFF' => ['OFF'];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function nullValues(): iterable
    {
        yield 'null' => [null];
        yield 'int 2' => [2];
        yield 'int -1' => [-1];
        yield 'float' => [1.5];
        yield 'string abc' => ['abc'];
        yield 'empty string' => [''];
        yield 'array' => [[]];
        yield 'object' => [new \stdClass()];
    }
}
