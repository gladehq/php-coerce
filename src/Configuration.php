<?php

declare(strict_types=1);

namespace GladeHq\PhpCoerce;

/**
 * @internal
 */
final class Configuration
{
    private const DEFAULT_NUMBER_FORMAT = 'auto';

    private const DEFAULT_DATE_FORMAT = 'auto';

    /** @var list<string> */
    private const DEFAULT_TRUTHY_VALUES = ['true', '1', 'yes', 'on'];

    /** @var list<string> */
    private const DEFAULT_FALSY_VALUES = ['false', '0', 'no', 'off'];

    private const DEFAULT_FLOAT_EPSILON = PHP_FLOAT_EPSILON;

    private static string $numberFormat = self::DEFAULT_NUMBER_FORMAT;

    private static string $dateFormat = self::DEFAULT_DATE_FORMAT;

    /** @var list<string> */
    private static array $truthyValues = self::DEFAULT_TRUTHY_VALUES;

    /** @var list<string> */
    private static array $falsyValues = self::DEFAULT_FALSY_VALUES;

    /** @var float */
    private static float $floatEpsilon = self::DEFAULT_FLOAT_EPSILON;

    private function __construct()
    {
    }

    /**
     * @param array{
     *     number_format?: string,
     *     date_format?: string,
     *     truthy_values?: list<string>,
     *     falsy_values?: list<string>,
     *     float_epsilon?: float,
     * } $options
     */
    public static function configure(array $options): void
    {
        if (isset($options['number_format'])) {
            self::setNumberFormat($options['number_format']);
        }

        if (isset($options['date_format'])) {
            self::setDateFormat($options['date_format']);
        }

        if (isset($options['truthy_values'])) {
            self::$truthyValues = array_map('strtolower', $options['truthy_values']);
        }

        if (isset($options['falsy_values'])) {
            self::$falsyValues = array_map('strtolower', $options['falsy_values']);
        }

        if (isset($options['float_epsilon'])) {
            self::setFloatEpsilon($options['float_epsilon']);
        }
    }

    public static function setNumberFormat(string $format): void
    {
        if (! in_array($format, ['auto', 'us', 'eu'], true)) {
            throw new \InvalidArgumentException(
                "Invalid number format '{$format}'. Allowed: 'auto', 'us', 'eu'."
            );
        }

        self::$numberFormat = $format;
    }

    public static function setDateFormat(string $format): void
    {
        self::$dateFormat = $format;
    }

    public static function getNumberFormat(): string
    {
        return self::$numberFormat;
    }

    public static function getDateFormat(): string
    {
        return self::$dateFormat;
    }

    /**
     * @return list<string>
     */
    public static function getTruthyValues(): array
    {
        return self::$truthyValues;
    }

    /**
     * @return list<string>
     */
    public static function getFalsyValues(): array
    {
        return self::$falsyValues;
    }

    public static function setFloatEpsilon(float $epsilon): void
    {
        if ($epsilon <= 0.0) {
            throw new \InvalidArgumentException('Float epsilon must be > 0.');
        }
        self::$floatEpsilon = $epsilon;
    }

    public static function getFloatEpsilon(): float
    {
        return self::$floatEpsilon;
    }

    public static function reset(): void
    {
        self::$numberFormat = self::DEFAULT_NUMBER_FORMAT;
        self::$dateFormat = self::DEFAULT_DATE_FORMAT;
        self::$truthyValues = self::DEFAULT_TRUTHY_VALUES;
        self::$falsyValues = self::DEFAULT_FALSY_VALUES;
        self::$floatEpsilon = self::DEFAULT_FLOAT_EPSILON;
    }
}
