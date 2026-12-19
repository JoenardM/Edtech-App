<?php

namespace App\Services;

use App\Services\AI\Prompts\MaterialPrompt;
use App\Services\AI\Prompts\QuizPrompt;
use App\Services\AI\Prompts\RubricPrompt;
use App\Services\AI\Prompts\SuggestionPrompt;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Optional: rewrites the rule-based suggestions with an AI model (Gemini or Claude).
 * Only aggregate class statistics are sent (no names, no emails). On any failure the
 * caller keeps the rule-based suggestions.
 *
 * Provider: AI_PROVIDER=gemini|anthropic. If unset, Gemini is used when GEMINI_API_KEY
 * is set, otherwise Anthropic.
 */
class AiSuggester
{
    private const TIMEOUT = 18;          // seconds, safely under the host's 30s PHP limit
    private const DRAFT_TIMEOUT = 25;    // quiz/material drafts; the browser retries once
    private const CALLS_PER_MINUTE = 10; // cached calls, whole site
    private const CACHE_TTL = 21600;     // 6 hours
    private const FAIL_TTL = 60;         // pause after a failure so users don't keep waiting

    private function provider(): string
    {
        $p = strtolower((string) config('services.ai_provider'));
        if (in_array($p, ['gemini', 'anthropic'], true)) {
            return $p;
        }

        return config('services.gemini.key') ? 'gemini' : 'anthropic';
    }

    public function enabled(): bool
    {
        return (bool) config('services.' . $this->provider() . '.key');
    }

    /**
     * @param  array  $stats       aggregate numbers only
     * @param  array  $fallback    rule-based suggestions in {tag,title,why,tips[]} shape
     */
    public function improve(string $audience, array $stats, array $fallback): array
    {
        if (!$this->enabled()) {
            return $fallback;
        }

        $list = $this->completeCached(
            SuggestionPrompt::text($audience, $stats),
            SuggestionPrompt::schema(),
            fn (array $data) => $this->cleanSuggestions($data),
        );

        return $list ?? $fallback;
    }

    private function cleanSuggestions(array $list): ?array
    {
        $clean = [];
        foreach ($list as $item) {
            if (!is_array($item) || empty($item['title']) || empty($item['tips']) || !is_array($item['tips'])) {
                continue;
            }
            $clean[] = [
                'tag' => (string) ($item['tag'] ?? 'Idea'),
                'title' => (string) $item['title'],
                'why' => (string) ($item['why'] ?? ''),
                'tips' => array_values(array_map('strval', $item['tips'])),
            ];
        }

        return $clean ?: null;
    }

    /**
     * Draft a learning material for an instructor to review and edit before posting.
     * $format: text | pptx | pdf. For pptx/pdf the reply also carries structured sections
     * (the browser turns them into the file). Returns null on failure.
     *
     * @return array{title:string,content:string,format:string,sections:array}|null
     */
    public function generateMaterial(string $courseName, string $topic, string $details = '', string $format = 'text'): ?array
    {
        if (!$this->enabled()) {
            return null;
        }
        $format = in_array($format, ['pptx', 'pdf'], true) ? $format : 'text';

        try {
            $data = $this->completeJson(
                MaterialPrompt::text($courseName, $topic, $details, $format),
                MaterialPrompt::schema($format),
                8000,
                self::DRAFT_TIMEOUT,
            );
            if ($data === null || empty($data['title'])) {
                return null;
            }

            if ($format === 'text') {
                if (empty($data['content'])) {
                    return null;
                }

                return [
                    'title' => mb_substr(trim((string) $data['title']), 0, 200),
                    'content' => mb_substr(trim((string) $data['content']), 0, 4800),
                    'format' => 'text',
                    'sections' => [],
                ];
            }

            $sections = [];
            foreach (array_slice((array) ($data['sections'] ?? []), 0, 12) as $sec) {
                if (!is_array($sec) || empty($sec['heading']) || empty($sec['points']) || !is_array($sec['points'])) {
                    continue;
                }
                $sections[] = [
                    'heading' => mb_substr(trim((string) $sec['heading']), 0, 120),
                    'points' => array_slice(array_values(array_filter(array_map(fn ($x) => mb_substr(trim((string) $x), 0, 400), $sec['points']))), 0, 8),
                ];
            }
            if (!$sections) {
                return null;
            }

            // Plain-text version for the Instructions box, so students can read it without opening the file
            $content = '';
            foreach ($sections as $sec) {
                $content .= $sec['heading'] . "\n";
                foreach ($sec['points'] as $pt) {
                    $content .= '- ' . $pt . "\n";
                }
                $content .= "\n";
            }

            return [
                'title' => mb_substr(trim((string) $data['title']), 0, 200),
                'content' => mb_substr(trim($content), 0, 4800),
                'format' => $format,
                'sections' => $sections,
            ];
        } catch (\Throwable $e) {
            Log::warning('AI material error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Draft quiz questions for the instructor to review. Returns a cleaned list
     * (see QuizSupport::sanitize) or null on failure.
     */
    public function generateQuiz(string $courseName, string $topic, int $count = 8, string $details = ''): ?array
    {
        if (!$this->enabled()) {
            return null;
        }
        $count = max(3, min(15, $count));

        try {
            $list = $this->completeJson(
                QuizPrompt::text($courseName, $topic, $count, $details),
                QuizPrompt::schema($count),
                8000,
                self::DRAFT_TIMEOUT,
            );
            if ($list === null) {
                return null;
            }
            // Some models wrap the array: {"questions": [...]}
            if (isset($list['questions']) && is_array($list['questions'])) {
                $list = $list['questions'];
            }
            // Map the schema's typed fields to the "correct" key QuizSupport expects
            $list = array_map(function ($q) {
                if (is_array($q)) {
                    $key = ($q['type'] ?? '') === 'tf' ? 'correct_bool' : 'correct_index';
                    $q['correct'] = $q[$key] ?? $q['correct'] ?? null;
                }

                return $q;
            }, $list);

            $clean = QuizSupport::sanitize($list);
            if (count($clean) < $count) {
                Log::warning('AI quiz short', ['asked' => $count, 'received' => count($list), 'kept' => count($clean)]);
            }

            return $clean ?: null;
        } catch (\Throwable $e) {
            Log::warning('AI quiz error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Draft a grading rubric whose points add up to $points. Always returns rows:
     * if the AI fails, a rule-based rubric is returned with source "fallback".
     *
     * @return array{criteria: array, source: string}
     */
    public function generateRubric(string $title, string $instructions, float $points): array
    {
        $result = $this->completeCached(
            RubricPrompt::text($title, $instructions, $points),
            RubricPrompt::schema(),
            function (array $data) use ($points) {
                $rows = RubricSupport::clean((array) ($data['criteria'] ?? []));
                $rows = count($rows) >= 2 ? RubricSupport::balance($rows, $points) : [];

                return $rows ? ['criteria' => $rows] : null;
            },
        );

        return $result
            ? ['criteria' => $result['criteria'], 'source' => 'ai']
            : ['criteria' => RubricSupport::fallback($points), 'source' => 'fallback'];
    }

    /**
     * Cached JSON completion. $clean validates/normalises the reply; only its non-null
     * result is cached, so bad output is never stored. Returns null on any failure.
     * Only cache misses count against the rate limit.
     *
     * @param  callable(array): ?array  $clean
     */
    public function completeCached(string $prompt, array $schema, callable $clean, int $ttl = self::CACHE_TTL, int $maxTokens = 4000): ?array
    {
        if (!$this->enabled()) {
            return null;
        }

        try {
            $cache = Cache::store('file');
            $provider = $this->provider();
            $key = 'ai:' . hash('sha256', json_encode([$provider, config("services.{$provider}.model"), $prompt, $schema]));

            if (is_array($hit = $cache->get($key))) {
                return $hit;
            }
            if ($cache->has($key . ':fail') || RateLimiter::tooManyAttempts('ai-provider', self::CALLS_PER_MINUTE)) {
                return null;
            }
            RateLimiter::hit('ai-provider', 60);

            $data = $this->completeJson($prompt, $schema, $maxTokens);
            $result = $data === null ? null : $clean($data);

            if ($result === null) {
                $cache->put($key . ':fail', true, self::FAIL_TTL);

                return null;
            }
            $cache->put($key, $result, $ttl);

            return $result;
        } catch (\Throwable $e) {
            Log::warning('AI cache error: ' . $e->getMessage());

            return null;
        }
    }

    /** complete() plus JSON decoding. Returns null if the reply is missing or not a JSON array/object. */
    public function completeJson(string $prompt, ?array $schema = null, int $maxTokens = 4000, int $timeout = self::TIMEOUT): ?array
    {
        $text = $this->complete($prompt, $schema, $maxTokens, $timeout);
        if ($text === null) {
            return null;
        }

        // Anthropic may still wrap the JSON in code fences
        $data = json_decode(trim(preg_replace('/^```(?:json)?|```$/m', '', $text)), true);

        return is_array($data) ? $data : null;
    }

    /** Send one prompt to the chosen provider. Returns the reply text, or null on failure or timeout. */
    public function complete(string $prompt, ?array $schema = null, int $maxTokens = 4000, int $timeout = self::TIMEOUT): ?string
    {
        if (!$this->enabled()) {
            return null;
        }

        try {
            return $this->provider() === 'gemini'
                ? $this->gemini($prompt, $schema, $maxTokens, $timeout)
                : $this->anthropic($prompt, $maxTokens, $timeout);
        } catch (\Throwable $e) {
            Log::warning('AI request error: ' . $e->getMessage());

            return null;
        }
    }

    private function gemini(string $prompt, ?array $schema, int $maxTokens, int $timeout): ?string
    {
        $model = config('services.gemini.model', 'gemini-3.6-flash');

        $config = ['responseMimeType' => 'application/json', 'maxOutputTokens' => $maxTokens];
        if ($schema !== null) {
            $config['responseSchema'] = $schema;
        }
        if (preg_match('/^gemini-[34]/', $model)) {
            $config['thinkingConfig'] = ['thinkingLevel' => 'low']; // faster replies, fits the timeout
        }

        $res = Http::timeout($timeout)
            ->connectTimeout(5)
            ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => $config,
            ]);

        if (!$res->successful()) {
            Log::warning('AI request failed (gemini)', ['status' => $res->status(), 'body' => $res->json('error.message')]);

            return null;
        }

        // A cut-off reply is broken JSON, so treat it as a failure
        if ($res->json('candidates.0.finishReason') === 'MAX_TOKENS') {
            Log::warning('AI reply truncated (gemini)');

            return null;
        }

        // Skip any "thought" parts; keep only the answer text
        return collect($res->json('candidates.0.content.parts', []))
            ->reject(fn ($p) => !empty($p['thought']))
            ->pluck('text')->filter()->implode('') ?: null;
    }

    private function anthropic(string $prompt, int $maxTokens, int $timeout): ?string
    {
        $res = Http::timeout($timeout)
            ->connectTimeout(5)
            ->withHeaders([
                'x-api-key' => config('services.anthropic.key'),
                'anthropic-version' => '2023-06-01',
            ])
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => config('services.anthropic.model', 'claude-sonnet-5-5'),
                'max_tokens' => $maxTokens,
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ]);

        if (!$res->successful()) {
            Log::warning('AI request failed (anthropic)', ['status' => $res->status()]);

            return null;
        }

        return collect($res->json('content', []))->where('type', 'text')->pluck('text')->implode("\n") ?: null;
    }
}
