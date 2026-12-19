<?php

namespace App\Services\AI\Prompts;

/** Prompt + schema for drafting a learning material ($format: text | pptx | pdf). */
class MaterialPrompt
{
    public static function text(string $courseName, string $topic, string $details, string $format): string
    {
        $head = "You are helping a university instructor prepare a learning material for the class \"{$courseName}\".\n"
            . "Topic: {$topic}\n"
            . ($details !== '' ? "Extra instructions from the instructor: {$details}\n" : '');

        if ($format === 'text') {
            return $head
                . "Write a clear, accurate study material for students: a short introduction, the key concepts with simple explanations and examples, and a brief summary.\n"
                . "Rules: plain text only (no markdown symbols such as #, * or backticks). Use short section titles on their own line and blank lines between sections. "
                . "Do not invent references, statistics or web links. Keep it under 3500 characters.\n"
                . 'Reply with JSON only: {"title": string (max 100 characters), "content": string}.';
        }

        $shape = $format === 'pptx'
            ? 'a slide deck of 6 to 8 content slides (each point is one short sentence, at most 20 words; the last slide is a summary)'
            : 'a study handout of 3 to 6 sections (each point is one or two clear sentences, at most 40 words)';

        return $head
            . "Create {$shape}, with 3 to 5 points per section. Be accurate and useful for students.\n"
            . "Rules: plain text only (no markdown symbols such as #, * or backticks, and no bullet characters). "
            . "Do not invent references, statistics or web links.\n"
            . 'Reply with JSON only: {"title": string (max 100 characters), "sections": [{"heading": string (max 70 characters), "points": [string, ...]}]}.';
    }

    public static function schema(string $format): array
    {
        $string = ['type' => 'STRING'];

        if ($format === 'text') {
            return [
                'type' => 'OBJECT',
                'properties' => ['title' => $string, 'content' => $string],
                'required' => ['title', 'content'],
            ];
        }

        return [
            'type' => 'OBJECT',
            'properties' => [
                'title' => $string,
                'sections' => [
                    'type' => 'ARRAY',
                    'items' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'heading' => $string,
                            'points' => ['type' => 'ARRAY', 'items' => $string],
                        ],
                        'required' => ['heading', 'points'],
                    ],
                ],
            ],
            'required' => ['title', 'sections'],
        ];
    }
}
