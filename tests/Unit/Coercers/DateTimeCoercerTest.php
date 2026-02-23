<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\DateTimeCoercer;
use GladeHq\PhpCoerce\Configuration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DateTimeCoercerTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    #[Test]
    public function it_returns_datetime_immutable_as_is(): void
    {
        $dt = new \DateTimeImmutable('2024-01-15');
        $this->assertSame($dt, DateTimeCoercer::coerce($dt));
    }

    #[Test]
    public function it_converts_mutable_datetime(): void
    {
        $dt = new \DateTime('2024-01-15');
        $result = DateTimeCoercer::coerce($dt);

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('2024-01-15', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_converts_unix_timestamp(): void
    {
        $result = DateTimeCoercer::coerce(1705276800);

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('2024-01-15', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_parses_iso_8601_string(): void
    {
        $result = DateTimeCoercer::coerce('2024-01-15T10:30:00+00:00');

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('2024-01-15', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_parses_common_date_string(): void
    {
        $result = DateTimeCoercer::coerce('2024-01-15');

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('2024-01-15', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_parses_datetime_with_time(): void
    {
        $result = DateTimeCoercer::coerce('2024-01-15 10:30:00');

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('10:30:00', $result->format('H:i:s'));
    }

    #[Test]
    public function it_returns_null_for_empty_string(): void
    {
        $this->assertNull(DateTimeCoercer::coerce(''));
        $this->assertNull(DateTimeCoercer::coerce('   '));
    }

    #[Test]
    public function it_returns_null_for_invalid_date_string(): void
    {
        $this->assertNull(DateTimeCoercer::coerce('not a date'));
    }

    #[Test]
    public function it_returns_null_for_null(): void
    {
        $this->assertNull(DateTimeCoercer::coerce(null));
    }

    #[Test]
    public function it_returns_null_for_non_date_types(): void
    {
        $this->assertNull(DateTimeCoercer::coerce(true));
        $this->assertNull(DateTimeCoercer::coerce([]));
        $this->assertNull(DateTimeCoercer::coerce(new \stdClass()));
    }

    #[Test]
    public function it_respects_configured_date_format(): void
    {
        Configuration::setDateFormat('d/m/Y');

        $result = DateTimeCoercer::coerce('15/01/2024');

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('2024-01-15', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_returns_null_when_format_does_not_match(): void
    {
        Configuration::setDateFormat('d/m/Y');

        $this->assertNull(DateTimeCoercer::coerce('2024-01-15'));
    }

    #[Test]
    public function it_returns_null_for_float(): void
    {
        $this->assertNull(DateTimeCoercer::coerce(3.14));
    }

    // ── Numeric string rejection in auto mode ──

    #[Test]
    public function it_returns_null_for_zero_string(): void
    {
        $this->assertNull(DateTimeCoercer::coerce('0'));
    }

    #[Test]
    public function it_returns_null_for_numeric_timestamp_string(): void
    {
        $this->assertNull(DateTimeCoercer::coerce('1705276800'));
    }

    #[Test]
    public function it_converts_zero_integer_as_epoch(): void
    {
        $result = DateTimeCoercer::coerce(0);

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('1970-01-01', $result->format('Y-m-d'));
    }

    #[Test]
    public function it_converts_negative_integer_timestamp(): void
    {
        $result = DateTimeCoercer::coerce(-1);

        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
        $this->assertSame('1969-12-31', $result->format('Y-m-d'));
    }

    // ── Strict format trailing garbage ──

    #[Test]
    public function it_rejects_trailing_garbage_in_strict_format(): void
    {
        Configuration::setDateFormat('d/m/Y');

        $this->assertNull(DateTimeCoercer::coerce('15/01/2024 garbage'));
    }
}
