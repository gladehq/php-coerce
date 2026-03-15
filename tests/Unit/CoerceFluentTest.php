<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit;

use GladeHq\PhpCoerce\Coerce;
use GladeHq\PhpCoerce\Configuration;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleIntEnum;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleStringEnum;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CoerceFluentTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    // ── Boolean ──

    #[Test]
    public function to_boolean_returns_nullable(): void
    {
        $this->assertTrue(Coerce::from('yes')->toBoolean());
        $this->assertNull(Coerce::from('abc')->toBoolean());
    }

    #[Test]
    public function to_boolean_or_returns_default(): void
    {
        $this->assertTrue(Coerce::from('yes')->toBooleanOr(false));
        $this->assertFalse(Coerce::from('abc')->toBooleanOr(false));
    }

    #[Test]
    public function is_truthy_and_falsy(): void
    {
        $this->assertTrue(Coerce::from('yes')->isTruthy());
        $this->assertFalse(Coerce::from('yes')->isFalsy());
        $this->assertTrue(Coerce::from('no')->isFalsy());
    }

    // ── Integer ──

    #[Test]
    public function to_integer_returns_nullable(): void
    {
        $this->assertSame(42, Coerce::from('42')->toInteger());
        $this->assertNull(Coerce::from('abc')->toInteger());
    }

    #[Test]
    public function to_integer_or_returns_default(): void
    {
        $this->assertSame(42, Coerce::from('42')->toIntegerOr(0));
        $this->assertSame(0, Coerce::from('abc')->toIntegerOr(0));
    }

    // ── Float ──

    #[Test]
    public function to_float_returns_nullable(): void
    {
        $this->assertSame(3.14, Coerce::from('3.14')->toFloat());
        $this->assertNull(Coerce::from('abc')->toFloat());
    }

    #[Test]
    public function to_float_or_returns_default(): void
    {
        $this->assertSame(3.14, Coerce::from('3.14')->toFloatOr(0.0));
        $this->assertSame(0.0, Coerce::from('abc')->toFloatOr(0.0));
    }

    // ── String ──

    #[Test]
    public function to_string_returns_nullable(): void
    {
        $this->assertSame('42', Coerce::from(42)->toString());
        $this->assertNull(Coerce::from(null)->toString());
    }

    #[Test]
    public function to_string_or_returns_default(): void
    {
        $this->assertSame('42', Coerce::from(42)->toStringOr(''));
        $this->assertSame('default', Coerce::from(null)->toStringOr('default'));
    }

    #[Test]
    public function to_string_or_empty(): void
    {
        $this->assertSame('', Coerce::from(null)->toStringOrEmpty());
        $this->assertSame('42', Coerce::from(42)->toStringOrEmpty());
    }

    // ── Array ──

    #[Test]
    public function to_array_returns_nullable(): void
    {
        $this->assertSame(['a', 'b'], Coerce::from('["a","b"]')->toArray());
        $this->assertNull(Coerce::from(null)->toArray());
    }

    #[Test]
    public function to_array_or_returns_default(): void
    {
        $this->assertSame(['a', 'b'], Coerce::from('["a","b"]')->toArrayOr([]));
        $this->assertSame([], Coerce::from(null)->toArrayOr([]));
    }

    #[Test]
    public function to_array_with_separator(): void
    {
        $this->assertSame(['a', 'b', 'c'], Coerce::from('a,b,c')->toArray(','));
    }

    // ── DateTime ──

    #[Test]
    public function to_date_time_returns_nullable(): void
    {
        $result = Coerce::from('2024-01-15')->toDateTime();
        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertNull(Coerce::from('not a date')->toDateTime());
    }

    #[Test]
    public function to_date_time_or_returns_default(): void
    {
        $default = new \DateTimeImmutable('2000-01-01');
        $result = Coerce::from('not a date')->toDateTimeOr($default);
        $this->assertSame($default, $result);
    }

    // ── Enum ──

    #[Test]
    public function to_enum_returns_nullable(): void
    {
        $this->assertSame(SampleStringEnum::Active, Coerce::from('active')->toEnum(SampleStringEnum::class));
        $this->assertNull(Coerce::from('invalid')->toEnum(SampleStringEnum::class));
    }

    #[Test]
    public function to_enum_or_returns_default(): void
    {
        $result = Coerce::from('invalid')->toEnumOr(SampleStringEnum::class, SampleStringEnum::Active);
        $this->assertSame(SampleStringEnum::Active, $result);
    }

    #[Test]
    public function to_enum_with_int_backed(): void
    {
        $this->assertSame(SampleIntEnum::Low, Coerce::from(1)->toEnum(SampleIntEnum::class));
        $this->assertSame(SampleIntEnum::Medium, Coerce::from('2')->toEnum(SampleIntEnum::class));
    }

    // ── Blank Detection ──

    #[Test]
    public function is_blank_and_present(): void
    {
        $this->assertTrue(Coerce::from(null)->isBlank());
        $this->assertTrue(Coerce::from('')->isBlank());
        $this->assertFalse(Coerce::from(0)->isBlank());
        $this->assertTrue(Coerce::from(0)->isPresent());
    }

    // ── New numeric fluent methods ──

    #[Test]
    public function to_bc_decimal_returns_nullable(): void
    {
        $this->assertSame('3.1400000000', Coerce::from(3.14)->toBcDecimal());
        $this->assertNull(Coerce::from('abc')->toBcDecimal());
    }

    #[Test]
    public function to_positive_int_returns_nullable(): void
    {
        $this->assertSame(5, Coerce::from(5)->toPositiveInt());
        $this->assertNull(Coerce::from(0)->toPositiveInt());
    }

    #[Test]
    public function to_positive_int_or_returns_default(): void
    {
        $this->assertSame(99, Coerce::from(0)->toPositiveIntOr(99));
        $this->assertSame(5, Coerce::from(5)->toPositiveIntOr(99));
    }

    #[Test]
    public function to_unsigned_int_returns_nullable(): void
    {
        $this->assertSame(0, Coerce::from(0)->toUnsignedInt());
        $this->assertNull(Coerce::from(-1)->toUnsignedInt());
    }

    #[Test]
    public function to_unsigned_int_or_returns_default(): void
    {
        $this->assertSame(99, Coerce::from(-1)->toUnsignedIntOr(99));
        $this->assertSame(0, Coerce::from(0)->toUnsignedIntOr(99));
    }

    #[Test]
    public function to_percent_returns_nullable(): void
    {
        $this->assertEqualsWithDelta(0.5, Coerce::from('50%')->toPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull(Coerce::from('abc%')->toPercent());
    }

    #[Test]
    public function to_percent_or_returns_default(): void
    {
        $this->assertEqualsWithDelta(0.0, Coerce::from('abc%')->toPercentOr(0.0), PHP_FLOAT_EPSILON);
    }

    #[Test]
    public function to_rounded_float_returns_nullable(): void
    {
        $this->assertSame(3.14, Coerce::from(3.14159)->toRoundedFloat(2));
        $this->assertNull(Coerce::from('abc')->toRoundedFloat(2));
    }

    #[Test]
    public function to_rounded_float_or_returns_default(): void
    {
        $this->assertSame(0.0, Coerce::from('abc')->toRoundedFloatOr(2, 0.0));
        $this->assertSame(3.14, Coerce::from(3.14159)->toRoundedFloatOr(2, 0.0));
    }

    // ── toNullIfBlank ──

    #[Test]
    public function to_null_if_blank_returns_null_for_blank_values(): void
    {
        $this->assertNull(Coerce::from(null)->toNullIfBlank());
        $this->assertNull(Coerce::from('')->toNullIfBlank());
        $this->assertNull(Coerce::from('   ')->toNullIfBlank());
        $this->assertNull(Coerce::from([])->toNullIfBlank());
    }

    #[Test]
    public function to_null_if_blank_returns_value_for_present_values(): void
    {
        $this->assertSame('hello', Coerce::from('hello')->toNullIfBlank());
        $this->assertSame(0, Coerce::from(0)->toNullIfBlank());
        $this->assertSame(false, Coerce::from(false)->toNullIfBlank());
    }

    // ── isEmail / isUrl fluent ──

    #[Test]
    public function is_email_fluent(): void
    {
        $this->assertTrue(Coerce::from('user@example.com')->isEmail());
        $this->assertFalse(Coerce::from('invalid')->isEmail());
        $this->assertFalse(Coerce::from(null)->isEmail());
    }

    #[Test]
    public function is_url_fluent(): void
    {
        $this->assertTrue(Coerce::from('https://example.com')->isUrl());
        $this->assertFalse(Coerce::from('not-a-url')->isUrl());
        $this->assertFalse(Coerce::from(null)->isUrl());
    }

    // ── coerceEach ──

    #[Test]
    public function coerce_each_transforms_array_elements(): void
    {
        $result = Coerce::from('[1,2,3]')->coerceEach(fn ($v) => Coerce::toInteger($v));
        $this->assertSame([1, 2, 3], $result);
    }

    #[Test]
    public function coerce_each_returns_null_for_non_array(): void
    {
        $this->assertNull(Coerce::from(null)->coerceEach(fn ($v) => $v));
    }
}
