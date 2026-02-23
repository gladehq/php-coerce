<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce\Coercers;

use GladeHq\PhpCoerce\Configuration;

/**
 * @internal
 */
final class DateTimeCoercer
{
    private function __construct()
    {
    }

    public static function coerce(mixed $value): ?\DateTimeImmutable
    {
        if ($value instanceof \DateTimeImmutable) {
            return $value;
        }

        if ($value instanceof \DateTime) {
            return \DateTimeImmutable::createFromMutable($value);
        }

        if (is_int($value)) {
            // Treat as Unix timestamp
            $result = \DateTimeImmutable::createFromFormat('U', (string) $value);

            return $result !== false ? $result : null;
        }

        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $format = Configuration::getDateFormat();

        if ($format !== 'auto') {
            $result = \DateTimeImmutable::createFromFormat($format, $value);

            if ($result === false) {
                return null;
            }

            $errors = \DateTimeImmutable::getLastErrors();

            if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
                return null;
            }

            return $result;
        }

        // Auto mode: numeric strings should be passed as int for timestamp handling
        if (is_numeric($value)) {
            return null;
        }

        // Auto mode: let PHP try to parse it natively
        try {
            return new \DateTimeImmutable($value);
        } catch (\Exception) {
            return null;
        }
    }
}
