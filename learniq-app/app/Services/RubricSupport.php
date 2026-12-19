<?php

namespace App\Services;

/** Cleaning, point balancing and the no-AI fallback for grading rubrics. */
class RubricSupport
{
    public const MAX_ROWS = 10;

    /** Trim rows and drop incomplete ones. Points are left as entered. */
    public static function clean(array $rows): array
    {
        $out = [];
        foreach (array_slice(array_values($rows), 0, self::MAX_ROWS) as $r) {
            if (!is_array($r)) {
                continue;
            }
            $name = mb_substr(trim((string) ($r['criterion'] ?? '')), 0, 150);
            $points = is_numeric($r['points'] ?? null) ? round((float) $r['points'], 2) : 0;
            if ($name === '' || $points <= 0) {
                continue;
            }
            $out[] = [
                'criterion' => $name,
                'description' => mb_substr(trim((string) ($r['description'] ?? '')), 0, 500),
                'points' => $points,
            ];
        }

        return $out;
    }

    public static function total(array $rows): float
    {
        return round(array_sum(array_column($rows, 'points')), 2);
    }

    /** Rescale the points (keeping their proportions) so they add up to exactly $total. */
    public static function balance(array $rows, float $total): array
    {
        // Whole points when the total is whole, otherwise hundredths
        $step = floor($total) == $total ? 1 : 0.01;
        $units = (int) round($total / $step);
        $rows = array_slice(array_values($rows), 0, max(0, $units));
        $sum = self::total($rows);
        if (!$rows || $sum <= 0) {
            return [];
        }

        $spare = $units - count($rows); // every row gets at least one unit
        $alloc = [];
        $rest = [];
        foreach ($rows as $i => $r) {
            $exact = $r['points'] / $sum * $spare;
            $alloc[$i] = 1 + (int) floor($exact);
            $rest[$i] = $exact - floor($exact);
        }
        arsort($rest);
        foreach (array_slice(array_keys($rest), 0, $units - array_sum($alloc)) as $i) {
            $alloc[$i]++;
        }
        foreach ($rows as $i => &$r) {
            $r['points'] = round($alloc[$i] * $step, 2);
        }

        return $rows;
    }

    /** Rule-based rubric used when the AI is off, slow or unusable. */
    public static function fallback(float $total): array
    {
        return self::balance([
            ['criterion' => 'Content and accuracy', 'description' => 'The work is correct and shows understanding of the topic.', 'points' => 40],
            ['criterion' => 'Completeness', 'description' => 'Every part of the instructions is answered.', 'points' => 30],
            ['criterion' => 'Organization and clarity', 'description' => 'Ideas are in a logical order and easy to follow.', 'points' => 20],
            ['criterion' => 'Presentation', 'description' => 'The work is neat, readable and in the required format.', 'points' => 10],
        ], $total);
    }
}
