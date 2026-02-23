<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Fixtures;

enum SampleIntEnum: int
{
    case Low = 1;
    case Medium = 2;
    case High = 3;
}
