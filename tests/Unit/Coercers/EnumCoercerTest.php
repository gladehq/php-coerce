<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\EnumCoercer;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleIntEnum;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleStringEnum;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleUnitEnum;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class EnumCoercerTest extends TestCase
{
    // ── String-backed enum ──

    #[Test]
    public function it_returns_enum_instance_as_is(): void
    {
        $this->assertSame(SampleStringEnum::Active, EnumCoercer::coerce(SampleStringEnum::Active, SampleStringEnum::class));
    }

    #[Test]
    public function it_coerces_string_to_string_enum(): void
    {
        $this->assertSame(SampleStringEnum::Active, EnumCoercer::coerce('active', SampleStringEnum::class));
    }

    #[Test]
    public function it_returns_null_for_invalid_string_enum_value(): void
    {
        $this->assertNull(EnumCoercer::coerce('invalid', SampleStringEnum::class));
    }

    // ── Int-backed enum ──

    #[Test]
    public function it_coerces_int_to_int_enum(): void
    {
        $this->assertSame(SampleIntEnum::Low, EnumCoercer::coerce(1, SampleIntEnum::class));
    }

    #[Test]
    public function it_returns_null_for_invalid_int_enum_value(): void
    {
        $this->assertNull(EnumCoercer::coerce(99, SampleIntEnum::class));
    }

    // ── Cross-type coercion ──

    #[Test]
    public function it_coerces_string_number_to_int_enum(): void
    {
        $this->assertSame(SampleIntEnum::Medium, EnumCoercer::coerce('2', SampleIntEnum::class));
    }

    #[Test]
    public function it_coerces_int_to_string_enum_via_string_cast(): void
    {
        // int 1 → string "1" for string-backed — but "1" isn't a valid value here
        $this->assertNull(EnumCoercer::coerce(1, SampleStringEnum::class));
    }

    // ── Null and edge cases ──

    #[Test]
    public function it_returns_null_for_null(): void
    {
        $this->assertNull(EnumCoercer::coerce(null, SampleStringEnum::class));
    }

    #[Test]
    public function it_returns_null_for_float(): void
    {
        $this->assertNull(EnumCoercer::coerce(1.5, SampleIntEnum::class));
    }

    #[Test]
    public function it_returns_null_for_float_string(): void
    {
        $this->assertNull(EnumCoercer::coerce('1.5', SampleIntEnum::class));
    }

    #[Test]
    public function it_returns_null_for_array(): void
    {
        $this->assertNull(EnumCoercer::coerce([], SampleStringEnum::class));
    }

    #[Test]
    public function it_returns_null_for_bool(): void
    {
        $this->assertNull(EnumCoercer::coerce(true, SampleStringEnum::class));
    }

    // ── Non-BackedEnum ──

    #[Test]
    public function it_returns_null_for_unit_enum(): void
    {
        /** @phpstan-ignore argument.type */
        $this->assertNull(EnumCoercer::coerce('Active', SampleUnitEnum::class));
    }
}
