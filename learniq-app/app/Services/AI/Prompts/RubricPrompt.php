<?php

namespace App\Services\AI\Prompts;

/** Prompt + schema for drafting a grading rubric. Only the title, instructions and points are sent. */
class RubricPrompt
{
    public static function text(string $title, string $instructions, float $points): string
    {
        return "You are helping a university instructor write a grading rubric.\n"
            . "Task title: {$title}\n"
            . ($instructions !== '' ? "Instructions given to students: {$instructions}\n" : '')
            . "Total points: {$points}\n"
            . "Write 3 to 5 grading criteria that fit this task. Each has a short name, one or two sentences saying what earns full points, and its points.\n"
            . "Rules: the points must add up to {$points}, plain text only (no markdown).\n"
            . 'Reply with JSON only: {"criteria":[{"criterion":string,"description":string,"points":number}]}';
    }

    public static function schema(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'criteria' => [
                    'type' => 'ARRAY',
                    'minItems' => 3,
                    'maxItems' => 5,
                    'items' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'criterion' => ['type' => 'STRING'],
                            'description' => ['type' => 'STRING'],
                            'points' => ['type' => 'NUMBER'],
                        ],
                        'required' => ['criterion', 'description', 'points'],
                    ],
                ],
            ],
            'required' => ['criteria'],
        ];
    }
}
