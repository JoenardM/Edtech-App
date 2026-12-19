<?php

namespace App\Services;

/**
 * The grading systems a class can show grades in.
 *
 * Scores are always stored as points and compared internally as a 0-100 percentage
 * (so statuses and insights keep working). A grading system only changes how a
 * percentage is *displayed*.
 */
class GradingSystem
{
    public const DEFAULT = 'percentage';

    /** key => [label, note, type, min, max]. Order is the order shown in the picker. */
    private const SYSTEMS = [
        'numeric-10' => ['label' => 'Numeric from 0 to 10',  'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 10],
        'numeric-12' => ['label' => 'Numeric from 0 to 12',  'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 12],
        'numeric-15' => ['label' => 'Numeric from 0 to 15',  'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 15],
        'numeric-20' => ['label' => 'Numeric from 0 to 20',  'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 20],
        'numeric-30' => ['label' => 'Numeric from 0 to 30',  'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 30],
        'percentage' => ['label' => 'Percentage from 0 to 100', 'note' => 'Decimals allowed', 'type' => 'percent'],
        'numeric-1-6' => ['label' => 'Numeric from 1 to 6',  'note' => 'Decimals allowed, 6 is best', 'type' => 'range', 'min' => 1, 'max' => 6],
        'numeric-6-1' => ['label' => 'Numeric from 6 to 1',  'note' => 'Decimals allowed, 1 is best', 'type' => 'range', 'min' => 6, 'max' => 1],
        'numeric-5'  => ['label' => 'Numeric from 0 to 5',   'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 5],
        'numeric-7'  => ['label' => 'Numeric from 0 to 7',   'note' => 'Decimals allowed', 'type' => 'range',   'min' => 0, 'max' => 7],
        'alpha'      => ['label' => 'Alphabetical from A to F', 'note' => 'Modifiers allowed (+ or -)', 'type' => 'alpha'],
        'custom'     => ['label' => 'Custom scale', 'note' => 'Set your own grades', 'type' => 'custom'],
    ];

    /** Starting rows for a new custom scale (PUP's 1.00 to 5.00): label => lowest percentage. */
    public const CUSTOM_DEFAULT = [
        ['label' => '1.00', 'min' => 97], ['label' => '1.25', 'min' => 94], ['label' => '1.50', 'min' => 91],
        ['label' => '1.75', 'min' => 88], ['label' => '2.00', 'min' => 85], ['label' => '2.25', 'min' => 82],
        ['label' => '2.50', 'min' => 79], ['label' => '2.75', 'min' => 76], ['label' => '3.00', 'min' => 75],
        ['label' => '5.00', 'min' => 0],
    ];

    /** Lowest percentage for each letter grade. */
    private const LETTERS = [
        'A+' => 97, 'A' => 93, 'A-' => 90,
        'B+' => 87, 'B' => 83, 'B-' => 80,
        'C+' => 77, 'C' => 73, 'C-' => 70,
        'D+' => 67, 'D' => 63, 'D-' => 60,
    ];

    public static function all(): array
    {
        return self::SYSTEMS;
    }

    public static function keys(): array
    {
        return array_keys(self::SYSTEMS);
    }

    public static function normalize(?string $key): string
    {
        return isset(self::SYSTEMS[$key]) ? $key : self::DEFAULT;
    }

    public static function label(?string $key): string
    {
        return self::SYSTEMS[self::normalize($key)]['label'];
    }

    /** Show a 0-100 percentage in the chosen system. Null (no grade yet) shows as a dash. */
    public static function format(?float $percent, ?string $key, ?array $custom = null): string
    {
        if ($percent === null) {
            return '–';
        }

        $percent = max(0.0, min(100.0, $percent));
        $s = self::SYSTEMS[self::normalize($key)];

        return match ($s['type']) {
            'percent' => self::trim($percent) . '%',
            'alpha' => self::letter($percent),
            'custom' => self::custom($percent, $custom ?: self::CUSTOM_DEFAULT),
            default => self::trim($s['min'] + ($percent / 100) * ($s['max'] - $s['min'])),
        };
    }

    /** $rows must be sorted from the highest "min" to the lowest. */
    private static function custom(float $percent, array $rows): string
    {
        foreach ($rows as $row) {
            if ($percent >= $row['min']) {
                return (string) $row['label'];
            }
        }

        return '–';
    }

    private static function letter(float $percent): string
    {
        foreach (self::LETTERS as $letter => $min) {
            if ($percent >= $min) {
                return $letter;
            }
        }

        return 'F';
    }

    /** One decimal at most, no trailing zeros: 8.50 => 8.5, 9.00 => 9 */
    private static function trim(float $n): string
    {
        return rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.');
    }
}
