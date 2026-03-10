<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit;

use GladeHq\PhpCoerce\Configuration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ConfigurationTest extends TestCase
{
    protected function tearDown(): void
    {
        Configuration::reset();
    }

    #[Test]
    public function it_has_sensible_defaults(): void
    {
        $this->assertSame('auto', Configuration::getNumberFormat());
        $this->assertSame('auto', Configuration::getDateFormat());
        $this->assertSame(['true', '1', 'yes', 'on'], Configuration::getTruthyValues());
        $this->assertSame(['false', '0', 'no', 'off'], Configuration::getFalsyValues());
    }

    #[Test]
    public function it_configures_via_array(): void
    {
        Configuration::configure([
            'number_format' => 'eu',
            'date_format' => 'd/m/Y',
            'truthy_values' => ['true', '1', 'yes', 'on', 'si'],
            'falsy_values' => ['false', '0', 'no', 'off', 'nein'],
        ]);

        $this->assertSame('eu', Configuration::getNumberFormat());
        $this->assertSame('d/m/Y', Configuration::getDateFormat());
        $this->assertContains('si', Configuration::getTruthyValues());
        $this->assertContains('nein', Configuration::getFalsyValues());
    }

    #[Test]
    public function it_sets_number_format_individually(): void
    {
        Configuration::setNumberFormat('us');
        $this->assertSame('us', Configuration::getNumberFormat());
    }

    #[Test]
    public function it_rejects_invalid_number_format(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Configuration::setNumberFormat('invalid');
    }

    #[Test]
    public function it_sets_date_format_individually(): void
    {
        Configuration::setDateFormat('m/d/Y');
        $this->assertSame('m/d/Y', Configuration::getDateFormat());
    }

    #[Test]
    public function it_resets_to_defaults(): void
    {
        Configuration::configure([
            'number_format' => 'eu',
            'date_format' => 'd/m/Y',
        ]);

        Configuration::reset();

        $this->assertSame('auto', Configuration::getNumberFormat());
        $this->assertSame('auto', Configuration::getDateFormat());
    }

    #[Test]
    public function it_normalizes_truthy_values_to_lowercase(): void
    {
        Configuration::configure([
            'truthy_values' => ['TRUE', 'Yes', 'ON'],
        ]);

        $this->assertSame(['true', 'yes', 'on'], Configuration::getTruthyValues());
    }

    #[Test]
    public function it_allows_partial_configuration(): void
    {
        Configuration::configure(['number_format' => 'us']);

        $this->assertSame('us', Configuration::getNumberFormat());
        $this->assertSame('auto', Configuration::getDateFormat());
    }

    // ── Float epsilon ──

    #[Test]
    public function it_has_php_float_epsilon_as_default(): void
    {
        $this->assertSame(PHP_FLOAT_EPSILON, Configuration::getFloatEpsilon());
    }

    #[Test]
    public function it_sets_float_epsilon_individually(): void
    {
        Configuration::setFloatEpsilon(0.001);
        $this->assertSame(0.001, Configuration::getFloatEpsilon());
    }

    #[Test]
    public function it_rejects_zero_float_epsilon(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Configuration::setFloatEpsilon(0.0);
    }

    #[Test]
    public function it_resets_float_epsilon_to_default(): void
    {
        Configuration::setFloatEpsilon(0.001);
        Configuration::reset();
        $this->assertSame(PHP_FLOAT_EPSILON, Configuration::getFloatEpsilon());
    }

    #[Test]
    public function it_configures_float_epsilon_via_array(): void
    {
        Configuration::configure(['float_epsilon' => 0.01]);
        $this->assertSame(0.01, Configuration::getFloatEpsilon());
    }
}
