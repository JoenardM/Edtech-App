<?php

namespace App\Services\AI\Prompts;

/** Prompt + schema for rewriting the rule-based suggestions / study tips. */
class SuggestionPrompt
{
    /** @param array $stats aggregate numbers only */
    public static function text(string $audience, array $stats): string
    {
        return "You help a university instructor or student. Audience: {$audience}.\n"
            . "Using ONLY these statistics, write 2 to 4 short, practical suggestions. The reader decides what to do.\n"
            . "Reply with JSON only: an array of objects {\"tag\":string,\"title\":string,\"why\":string,\"tips\":[string,...]}.\n\n"
            . 'Statistics: ' . json_encode($stats);
    }

    public static function schema(): array
    {
        return [
            'type' => 'ARRAY',
            'items' => [
                'type' => 'OBJECT',
                'properties' => [
                    'tag' => ['type' => 'STRING'],
                    'title' => ['type' => 'STRING'],
                    'why' => ['type' => 'STRING'],
                    'tips' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                ],
                'required' => ['tag', 'title', 'why', 'tips'],
            ],
        ];
    }
}
