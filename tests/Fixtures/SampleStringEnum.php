<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Tests\Fixtures;

enum SampleStringEnum: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
