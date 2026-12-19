<?php

namespace App\Services;

use App\Models\QuizQuestion;

/** Cleaning and auto-grading of quiz questions. */
class QuizSupport
{
    public const TYPES = ['mc', 'tf', 'short'];

    /**
     * Clean questions coming from the browser or the AI. Invalid ones are dropped.
     * Shape in: mc {type,question,options[],correct:int} | tf {type,question,correct:bool} | short {type,question,answers[]|"a; b"}
     * Shape out: {type, question, options[], answer}
     */
    public static function sanitize(array $raw): array
    {
        $out = [];
        foreach (array_slice(array_values($raw), 0, 50) as $q) {
            if (!is_array($q)) {
                continue;
            }
            $type = $q['type'] ?? '';
            $text = mb_substr(trim((string) ($q['question'] ?? '')), 0, 500);
            if (!in_array($type, self::TYPES, true) || $text === '') {
                continue;
            }

            if ($type === 'mc') {
                $opts = [];
                $map = [];
                foreach (array_slice((array) ($q['options'] ?? []), 0, 6, true) as $i => $o) {
                    $o = mb_substr(trim((string) $o), 0, 200);
                    if ($o !== '') {
                        $map[(int) $i] = count($opts);
                        $opts[] = $o;
                    }
                }
                $c = $q['correct'] ?? null;
                if (count($opts) < 2 || !is_numeric($c) || !isset($map[(int) $c])) {
                    continue;
                }
                $out[] = ['type' => 'mc', 'question' => $text, 'options' => $opts, 'answer' => $map[(int) $c]];
            } elseif ($type === 'tf') {
                $c = $q['correct'] ?? null;
                if (is_string($c)) {
                    $c = strtolower(trim($c)) === 'true' ? true : (strtolower(trim($c)) === 'false' ? false : null);
                }
                if (!is_bool($c)) {
                    continue;
                }
                $out[] = ['type' => 'tf', 'question' => $text, 'options' => [], 'answer' => $c];
            } else {
                $a = $q['answers'] ?? [];
                if (is_string($a)) {
                    $a = explode(';', $a);
                }
                $answers = [];
                foreach ((array) $a as $x) {
                    $x = mb_substr(trim((string) $x), 0, 100);
                    if ($x !== '') {
                        $answers[] = $x;
                    }
                }
                $answers = array_slice(array_values(array_unique($answers)), 0, 5);
                if (!$answers) {
                    continue;
                }
                $out[] = ['type' => 'short', 'question' => $text, 'options' => [], 'answer' => $answers];
            }
        }

        return $out;
    }

    /** Lowercase, trim, collapse spaces and strip edge punctuation, so "  Paris. " matches "paris". */
    public static function norm(string $s): string
    {
        $s = mb_strtolower(trim($s));
        $s = preg_replace('/\s+/u', ' ', $s) ?? $s;

        return trim($s, " \t\n\r\0\x0B.,;:!?\"'");
    }

    public static function isCorrect(QuizQuestion $q, $given): bool
    {
        if ($given === null || $given === '') {
            return false;
        }

        return match ($q->type) {
            'mc' => is_numeric($given) && (int) $given === (int) $q->answer,
            'tf' => in_array((string) $given, ['true', 'false'], true) && ((string) $given === 'true') === (bool) $q->answer,
            'short' => in_array(self::norm((string) $given), array_map(fn ($a) => self::norm((string) $a), (array) $q->answer), true)
                && self::norm((string) $given) !== '',
            default => false,
        };
    }

    /** @param iterable<QuizQuestion> $questions */
    public static function grade(iterable $questions, array $given): array
    {
        $total = 0;
        $correct = 0;
        foreach ($questions as $q) {
            $total++;
            if (self::isCorrect($q, $given[$q->id] ?? null)) {
                $correct++;
            }
        }

        return ['correct' => $correct, 'total' => $total];
    }
}
