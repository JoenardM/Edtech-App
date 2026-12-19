<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Turns scores and submissions into the numbers the UI shows
 * (averages, statuses, weak topics, students who may need support).
 */
class InsightService
{
    public const OK = 75;    // average >= 75  => On track
    public const WATCH = 60; // average >= 60  => Watch, below => Needs support

    public static function status(?float $avg, int $missing = 0): array
    {
        if ($avg === null && $missing === 0) {
            return ['key' => 'none', 'label' => 'No scores yet', 'badge' => 'badge-neutral'];
        }
        if (($avg !== null && $avg < self::WATCH) || $missing >= 2) {
            return ['key' => 'risk', 'label' => 'Needs support', 'badge' => 'badge-risk'];
        }
        if (($avg !== null && $avg < self::OK) || $missing === 1) {
            return ['key' => 'watch', 'label' => 'Watch', 'badge' => 'badge-watch'];
        }

        return ['key' => 'ok', 'label' => 'On track', 'badge' => 'badge-ok'];
    }

    public static function badgeForPercent(?float $p): string
    {
        if ($p === null) {
            return 'badge-neutral';
        }

        return $p < self::WATCH ? 'badge-risk' : ($p < self::OK ? 'badge-watch' : 'badge-ok');
    }

    /**
     * Average of [percent, weight] pairs.
     * Weighted (sum(percent * weight) / sum(weight)) when $weighted, otherwise the classic
     * arithmetic average (sum of grades / number of grades). In weighted mode, work with no
     * weight (or a weight of 0) does not count.
     */
    public static function average(array $pairs, bool $weighted): ?float
    {
        if ($weighted) {
            $pairs = array_filter($pairs, fn ($p) => $p[1] !== null && $p[1] > 0);
            $total = array_sum(array_column($pairs, 1));

            return $total > 0
                ? array_sum(array_map(fn ($p) => $p[0] * $p[1], $pairs)) / $total
                : null;
        }

        return $pairs ? array_sum(array_column($pairs, 0)) / count($pairs) : null;
    }

    /** True when any graded item in the class has a weight, so weighted averages apply. */
    private static function usesWeights($posts): bool
    {
        return $posts->contains(fn (Post $p) => $p->weight !== null && $p->weight > 0);
    }

    /** Everything the teacher-side pages need for one class. */
    public function courseStats(Course $course): array
    {
        $students = $course->students()->get();
        $posts = $course->posts()->published()->graded()
            ->where('visibility', 'public')
            ->with(['topic', 'submissions'])
            ->orderBy('created_at')
            ->get();

        $weighted = self::usesWeights($posts);

        $rows = $students->map(function (User $student) use ($posts, $weighted) {
            $items = [];
            $scored = [];
            $missing = 0;

            foreach ($posts as $post) {
                $sub = $post->submissions->firstWhere('user_id', $student->id);
                $pct = $sub?->percent($post->points);
                $late = $sub?->turned_in_at && $post->due_date
                    && $sub->turned_in_at->copy()->startOfDay()->gt($post->due_date);

                if ($pct !== null) {
                    $state = 'scored';
                    $scored[] = [$pct, $post->weight];
                } elseif ($sub?->turned_in_at) {
                    $state = 'turned_in';
                } elseif ($post->due_date && $post->due_date->isPast() && !$post->due_date->isToday()) {
                    $state = 'missing';
                    $missing++;
                } else {
                    $state = 'pending';
                }

                $items[] = ['post' => $post, 'percent' => $pct, 'state' => $state, 'late' => (bool) $late];
            }

            $avg = ($a = self::average($scored, $weighted)) !== null ? round($a, 1) : null;

            return [
                'user' => $student,
                'items' => $items,
                'avg' => $avg,
                'missing' => $missing,
                'status' => self::status($avg, $missing),
            ];
        });

        // Topic performance: class average per topic, lowest first.
        $topics = $posts->filter(fn (Post $p) => $p->topic)->groupBy(fn (Post $p) => $p->topic->name)
            ->map(function (Collection $group, string $name) {
                $all = [];
                $parts = [];
                foreach ($group as $post) {
                    $pcts = $post->submissions->map(fn ($s) => $s->percent($post->points))->filter(fn ($v) => $v !== null);
                    if ($pcts->isNotEmpty()) {
                        $a = round($pcts->avg(), 0);
                        $all = array_merge($all, $pcts->all());
                        $parts[] = $post->heading() . ': ' . $a . '%';
                    }
                }

                return $all ? ['name' => $name, 'avg' => (int) round(array_sum($all) / count($all)), 'detail' => implode(' · ', $parts)] : null;
            })->filter()->sortBy('avg')->values();

        // Turn-in rate across items whose due date has passed or that have any submission.
        $expected = 0;
        $done = 0;
        foreach ($posts as $post) {
            $expected += $students->count();
            $done += $post->submissions->filter->isComplete()->count();
        }

        return [
            'students' => $rows,
            'posts' => $posts,
            'topics' => $topics,
            'total' => $students->count(),
            'support' => $rows->filter(fn ($r) => $r['status']['key'] === 'risk')->values(),
            'watch' => $rows->filter(fn ($r) => $r['status']['key'] === 'watch')->values(),
            'turnInRate' => $expected ? (int) round($done / $expected * 100) : null,
            'weighted' => $weighted,
        ];
    }

    /** One student's view of one class, including class averages. */
    public function studentStats(Course $course, User $student): array
    {
        $posts = $course->posts()->published()->graded()
            ->where('visibility', 'public')
            ->with(['topic', 'submissions'])
            ->orderBy('created_at')
            ->get();

        $rows = [];
        $scored = [];
        $byTopic = [];
        $weighted = self::usesWeights($posts);

        foreach ($posts as $post) {
            $mine = $post->submissions->firstWhere('user_id', $student->id);
            $pct = $mine?->percent($post->points);
            $classPcts = $post->submissions->map(fn ($s) => $s->percent($post->points))->filter(fn ($v) => $v !== null);
            $classAvg = $classPcts->isNotEmpty() ? (int) round($classPcts->avg()) : null;

            $rows[] = [
                'post' => $post,
                'percent' => $pct,
                'classAvg' => $classAvg,
                'complete' => (bool) $mine?->isComplete(),
            ];

            if ($pct !== null) {
                $scored[] = [$pct, $post->weight];
                if ($post->topic) {
                    $byTopic[$post->topic->name]['mine'][] = $pct;
                    $byTopic[$post->topic->name]['class'][] = $classAvg ?? $pct;
                    $byTopic[$post->topic->name]['posts'][] = $post->heading();
                }
            }
        }

        $topics = collect($byTopic)->map(fn ($v, $name) => [
            'name' => $name,
            'mine' => (int) round(array_sum($v['mine']) / count($v['mine'])),
            'class' => (int) round(array_sum($v['class']) / count($v['class'])),
            'detail' => implode(', ', $v['posts']),
        ])->sortBy('mine')->values();

        $avg = ($a = self::average($scored, $weighted)) !== null ? (int) round($a) : null;

        $next = $posts->first(function (Post $p) use ($rows, $posts) {
            $row = collect($rows)->first(fn ($r) => $r['post']->id === $p->id);
            return $p->due_date && !$p->due_date->isPast() && !($row['complete'] ?? false);
        });

        return [
            'rows' => collect($rows),
            'weighted' => $weighted,
            'avg' => $avg,
            'status' => self::status($avg === null ? null : (float) $avg),
            'topics' => $topics,
            'lowest' => $topics->first(),
            'next' => $next,
        ];
    }

    /** Rule-based suggestions for a class, in the {tag,title,why,tips[]} shape the UI renders. */
    public function suggestionsFor(Course $course): array
    {
        $s = $this->courseStats($course);
        $out = [];

        $weak = $s['topics']->first();
        if ($weak && $weak['avg'] < self::OK) {
            $out[] = [
                'tag' => $weak['name'],
                'title' => "Walk through {$weak['name']} with a worked example",
                'why' => "{$weak['name']} is the weakest topic at {$weak['avg']}% across graded work.",
                'tips' => [
                    'Open the next class with one worked example, step by step.',
                    'Follow it with a short ungraded practice set.',
                    'Ask students to explain the idea back in their own words.',
                ],
            ];
        }

        if ($s['support']->isNotEmpty()) {
            $n = $s['support']->count();
            $out[] = [
                'tag' => 'Students to check in with',
                'title' => 'Offer a short consultation',
                'why' => "{$n} of {$s['total']} students are below " . self::WATCH . '% or missing work.',
                'tips' => [
                    'Post consultation hours and invite students to drop in.',
                    'Send a private note to students with missing work.',
                    'Consider pairing students who are catching up with peer tutors.',
                ],
            ];
        }

        if ($s['turnInRate'] !== null && $s['turnInRate'] < 85) {
            $out[] = [
                'tag' => 'Turn-in rate',
                'title' => 'Follow up on missing work',
                'why' => "Only {$s['turnInRate']}% of expected work has been turned in.",
                'tips' => [
                    'Post a reminder on the stream before the next due date.',
                    'Consider a short grace period for the latest item.',
                ],
            ];
        }

        if (!$out) {
            $out[] = [
                'tag' => 'On track',
                'title' => 'Keep your current pace',
                'why' => 'No weak topics or students needing support were found in the current results.',
                'tips' => ['Check back after the next quiz or assignment is graded.'],
            ];
        }

        return $out;
    }

    /** Rule-based study tips for one student in one class. */
    public function tipsFor(Course $course, User $student): array
    {
        $s = $this->studentStats($course, $student);
        $out = [];

        if ($s['lowest'] && $s['lowest']['mine'] < self::OK) {
            $t = $s['lowest'];
            $out[] = [
                'tag' => $t['name'],
                'title' => "Review {$t['name']} in small steps",
                'why' => "{$t['name']} is your lowest topic at {$t['mine']}% (class average {$t['class']}%).",
                'tips' => [
                    'Redo one problem from this topic on paper, writing out each step.',
                    'List the questions you missed and why.',
                    'Check your work against the lesson materials.',
                ],
            ];
        }

        if ($s['next']) {
            $out[] = [
                'tag' => 'Coming up',
                'title' => 'Prepare for ' . $s['next']->heading(),
                'why' => 'It is due ' . $s['next']->due_date->format('M j, Y') . '.',
                'tips' => ['Do 5 to 8 short practice items.', 'Redo the ones you missed the next day.'],
            ];
        }

        if (($s['avg'] ?? 100) < self::OK) {
            $out[] = [
                'tag' => 'Your scores',
                'title' => 'Ask for a short consultation',
                'why' => "Your current average is {$s['avg']}%.",
                'tips' => ['Bring one problem you got stuck on.', 'Ask what to focus on next.', 'Consider studying with a classmate.'],
            ];
        }

        if (!$out) {
            $out[] = [
                'tag' => 'Nice work',
                'title' => 'Keep up your routine',
                'why' => 'Your recent results are on track.',
                'tips' => ['Keep reviewing a little after each class.'],
            ];
        }

        return $out;
    }
}
