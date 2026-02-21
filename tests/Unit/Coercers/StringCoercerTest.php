<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\StringCoercer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StringCoercerTest extends TestCase
{
    #[Test]
    #[DataProvider('coercibleValues')]
    public function it_coerces_values_to_string(mixed $value, string $expected): void
    {
        $this->assertSame($expected, StringCoercer::coerce($value));
    }

    #[Test]
    #[DataProvider('nullValues')]
    public function it_returns_null_for_non_coercible_values(mixed $value): void
    {
        $this->assertNull(StringCoercer::coerce($value));
    }

    #[Test]
    public function coerce_or_empty_returns_empty_string_for_null(): void
    {
        $this->assertSame('', StringCoercer::coerceOrEmpty(null));
    }

    #[Test]
    public function coerce_or_empty_returns_value_when_coercible(): void
    {
        $this->assertSame('42', StringCoercer::coerceOrEmpty(42));
    }

    #[Test]
    public function coerce_or_empty_returns_empty_for_non_coercible(): void
    {
        $this->assertSame('', StringCoercer::coerceOrEmpty([]));
    }

    #[Test]
    public function it_handles_stringable_objects(): void
    {
        $obj = new class () implements \Stringable {
            public function __toString(): string
            {
                return 'stringable';
            }
        };

        $this->assertSame('stringable', StringCoercer::coerce($obj));
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function coercibleValues(): iterable
    {
        yield 'string' => ['hello', 'hello'];
        yield 'empty string' => ['', ''];
        yield 'integer' => [42, '42'];
        yield 'zero' => [0, '0'];
        yield 'negative int' => [-5, '-5'];
        yield 'float' => [3.14, '3.14'];
        yield 'bool true' => [true, 'true'];
        yield 'bool false' => [false, 'false'];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function nullValues(): iterable
    {
        yield 'null' => [null];
        yield 'array' => [[]];
        yield 'object' => [new \stdClass()];
    }
}
