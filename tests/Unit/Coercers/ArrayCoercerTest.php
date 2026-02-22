<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Coercers;

use GladeHq\PhpCoerce\Coercers\ArrayCoercer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ArrayCoercerTest extends TestCase
{
    #[Test]
    public function it_returns_arrays_as_is(): void
    {
        $this->assertSame([1, 2, 3], ArrayCoercer::coerce([1, 2, 3]));
    }

    #[Test]
    public function it_returns_null_for_null(): void
    {
        $this->assertNull(ArrayCoercer::coerce(null));
    }

    #[Test]
    public function it_converts_json_array_string(): void
    {
        $this->assertSame(['a', 'b', 'c'], ArrayCoercer::coerce('["a","b","c"]'));
    }

    #[Test]
    public function it_converts_json_object_string(): void
    {
        $this->assertSame(['key' => 'value'], ArrayCoercer::coerce('{"key":"value"}'));
    }

    #[Test]
    public function it_splits_by_separator(): void
    {
        $this->assertSame(['a', 'b', 'c'], ArrayCoercer::coerce('a,b,c', ','));
    }

    #[Test]
    public function it_trims_separator_split_values(): void
    {
        $this->assertSame(['a', 'b', 'c'], ArrayCoercer::coerce('a , b , c', ','));
    }

    #[Test]
    public function it_splits_by_pipe_separator(): void
    {
        $this->assertSame(['one', 'two', 'three'], ArrayCoercer::coerce('one|two|three', '|'));
    }

    #[Test]
    public function it_wraps_scalars_in_array(): void
    {
        $this->assertSame([42], ArrayCoercer::coerce(42));
        $this->assertSame([3.14], ArrayCoercer::coerce(3.14));
        $this->assertSame([true], ArrayCoercer::coerce(true));
        $this->assertSame(['hello'], ArrayCoercer::coerce('hello'));
    }

    #[Test]
    public function it_converts_traversable_to_array(): void
    {
        $generator = (function () {
            yield 'a';
            yield 'b';
            yield 'c';
        })();

        $this->assertSame(['a', 'b', 'c'], ArrayCoercer::coerce($generator));
    }

    #[Test]
    public function it_returns_null_for_non_convertible(): void
    {
        $this->assertNull(ArrayCoercer::coerce(new \stdClass()));
    }

    #[Test]
    public function json_takes_priority_over_separator(): void
    {
        $this->assertSame(['a', 'b'], ArrayCoercer::coerce('["a","b"]', ','));
    }

    #[Test]
    public function it_handles_invalid_json_gracefully(): void
    {
        $this->assertSame(['not json'], ArrayCoercer::coerce('not json'));
    }

    #[Test]
    public function it_rejects_json_scalars(): void
    {
        // JSON "42" decodes to int, not array — should wrap as string
        $this->assertSame(['42'], ArrayCoercer::coerce('42'));
    }

    // ── Edge cases ──

    #[Test]
    public function it_converts_empty_json_array(): void
    {
        $this->assertSame([], ArrayCoercer::coerce('[]'));
    }

    #[Test]
    public function it_converts_empty_json_object(): void
    {
        $this->assertSame([], ArrayCoercer::coerce('{}'));
    }

    #[Test]
    public function it_converts_traversable_with_string_keys(): void
    {
        $generator = (function () {
            yield 'x' => 1;
            yield 'y' => 2;
        })();

        $this->assertSame(['x' => 1, 'y' => 2], ArrayCoercer::coerce($generator));
    }

    #[Test]
    public function it_handles_trailing_separator(): void
    {
        $this->assertSame(['a', 'b', ''], ArrayCoercer::coerce('a,b,', ','));
    }
}
