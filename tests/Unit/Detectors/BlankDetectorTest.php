<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Unit\Detectors;

use GladeHq\PhpCoerce\Detectors\BlankDetector;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BlankDetectorTest extends TestCase
{
    #[Test]
    #[DataProvider('blankValues')]
    public function it_detects_blank_values(mixed $value): void
    {
        $this->assertTrue(BlankDetector::isBlank($value));
        $this->assertFalse(BlankDetector::isPresent($value));
    }

    #[Test]
    #[DataProvider('presentValues')]
    public function it_detects_present_values(mixed $value): void
    {
        $this->assertFalse(BlankDetector::isBlank($value));
        $this->assertTrue(BlankDetector::isPresent($value));
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function blankValues(): iterable
    {
        yield 'null' => [null];
        yield 'empty string' => [''];
        yield 'whitespace only' => ['   '];
        yield 'tabs and newlines' => ["\t\n "];
        yield 'empty array' => [[]];
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function presentValues(): iterable
    {
        yield 'zero integer' => [0];
        yield 'zero float' => [0.0];
        yield 'string zero' => ['0'];
        yield 'false' => [false];
        yield 'true' => [true];
        yield 'non-empty string' => ['hello'];
        yield 'non-empty array' => [[1, 2, 3]];
        yield 'negative zero' => [-0];
        yield 'object' => [new \stdClass()];
    }
}
