<?php

namespace App\Services\AI\Prompts;

/** Prompt + schema for drafting quiz questions. */
class QuizPrompt
{
    public static function text(string $courseName, string $topic, int $count, string $details): string
    {
        return "You are helping a university instructor write a quiz for the class \"{$courseName}\".\n"
            . "Topic: {$topic}\n"
            . ($details !== '' ? "Extra instructions from the instructor: {$details}\n" : '')
            . "Write exactly {$count} questions. Mostly multiple choice, a few true/false, and at most 2 short-answer questions whose answer is 1 to 3 words.\n"
            . "Rules: be accurate, each question has one clearly correct answer, multiple choice has exactly 4 options with only one correct, plain text only (no markdown), no trick questions.\n"
            . "Reply with JSON only: an array of exactly {$count} objects. Every object has all these fields:\n"
            . '{"type":"mc"|"tf"|"short","question":string,"options":[string],"correct_index":integer,"correct_bool":boolean,"answers":[string]}' . "\n"
            . "mc: 4 options and correct_index 0-3. tf: correct_bool is the right answer. short: answers lists the accepted answers.\n"
            . 'For fields a type does not use, send [], 0 or false.';
    }

    /** One flat object for all types: a single "correct" field cannot be both a number and a boolean. */
    public static function schema(int $count): array
    {
        return [
            'type' => 'ARRAY',
            'minItems' => $count,
            'maxItems' => $count,
            'items' => [
                'type' => 'OBJECT',
                'properties' => [
                    'type' => ['type' => 'STRING', 'enum' => ['mc', 'tf', 'short']],
                    'question' => ['type' => 'STRING'],
                    'options' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                    'correct_index' => ['type' => 'INTEGER'],
                    'correct_bool' => ['type' => 'BOOLEAN'],
                    'answers' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                ],
                // All required, otherwise the model may skip the answer and the question gets dropped
                'required' => ['type', 'question', 'options', 'correct_index', 'correct_bool', 'answers'],
            ],
        ];
    }
}
