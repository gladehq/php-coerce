<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit;

use GladeHq\PhpCoerce\Coerce;
use GladeHq\PhpCoerce\Configuration;
use GladeHq\PhpCoerce\Tests\Fixtures\SampleStringEnum;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CoerceStaticTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    // ── Configuration delegation ──

    #[Test]
    public function it_configures_via_static_api(): void
    {
        Coerce::configure(['number_format' => 'eu']);
        $this->assertSame('eu', Configuration::getNumberFormat());
    }

    #[Test]
    public function it_sets_number_format(): void
    {
        Coerce::setNumberFormat('us');
        $this->assertSame('us', Configuration::getNumberFormat());
    }

    #[Test]
    public function it_sets_date_format(): void
    {
        Coerce::setDateFormat('d/m/Y');
        $this->assertSame('d/m/Y', Configuration::getDateFormat());
    }

    #[Test]
    public function it_resets_configuration(): void
    {
        Coerce::setNumberFormat('eu');
        Coerce::resetConfiguration();
        $this->assertSame('auto', Configuration::getNumberFormat());
    }

    // ── Static API delegates correctly ──

    #[Test]
    public function it_delegates_to_boolean(): void
    {
        $this->assertTrue(Coerce::toBoolean('yes'));
        $this->assertFalse(Coerce::toBoolean('no'));
        $this->assertNull(Coerce::toBoolean('abc'));
    }

    #[Test]
    public function it_delegates_truthy_and_falsy(): void
    {
        $this->assertTrue(Coerce::isTruthy(true));
        $this->assertTrue(Coerce::isFalsy(false));
    }

    #[Test]
    public function it_delegates_blank_detection(): void
    {
        $this->assertTrue(Coerce::isBlank(null));
        $this->assertTrue(Coerce::isBlank(''));
        $this->assertTrue(Coerce::isPresent(0));
        $this->assertTrue(Coerce::isPresent('0'));
    }

    #[Test]
    public function it_delegates_to_integer(): void
    {
        $this->assertSame(42, Coerce::toInteger('42'));
        $this->assertNull(Coerce::toInteger('abc'));
    }

    #[Test]
    public function it_delegates_to_float(): void
    {
        $this->assertSame(3.14, Coerce::toFloat('3.14'));
        $this->assertNull(Coerce::toFloat('abc'));
    }

    #[Test]
    public function it_delegates_to_string(): void
    {
        $this->assertSame('42', Coerce::toString(42));
        $this->assertNull(Coerce::toString(null));
    }

    #[Test]
    public function it_delegates_to_string_or_empty(): void
    {
        $this->assertSame('', Coerce::toStringOrEmpty(null));
        $this->assertSame('42', Coerce::toStringOrEmpty(42));
    }

    #[Test]
    public function it_delegates_to_array(): void
    {
        $this->assertSame(['a', 'b'], Coerce::toArray('["a","b"]'));
        $this->assertSame(['a', 'b'], Coerce::toArray('a,b', ','));
    }

    #[Test]
    public function it_delegates_to_date_time(): void
    {
        $result = Coerce::toDateTime('2024-01-15');
        $this->assertInstanceOf(\DateTimeImmutable::class, $result);
    }

    #[Test]
    public function it_delegates_to_enum(): void
    {
        $this->assertSame(SampleStringEnum::Active, Coerce::toEnum('active', SampleStringEnum::class));
        $this->assertNull(Coerce::toEnum('invalid', SampleStringEnum::class));
    }

    #[Test]
    public function it_delegates_equals(): void
    {
        $this->assertTrue(Coerce::equals(42, '42'));
        $this->assertFalse(Coerce::equals(42, '43'));
    }

    #[Test]
    public function it_delegates_is_one_of(): void
    {
        $this->assertTrue(Coerce::isOneOf('42', [1, 42, 100]));
        $this->assertFalse(Coerce::isOneOf(99, [1, 42, 100]));
    }

    #[Test]
    public function it_creates_fluent_wrapper(): void
    {
        $fluent = Coerce::from('42');
        $this->assertSame(42, $fluent->toInteger());
    }
}
