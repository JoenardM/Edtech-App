<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const GRADED_KINDS = ['assignment', 'quiz', 'question'];

    protected $fillable = [
        'course_id', 'user_id', 'topic_id', 'kind', 'title', 'body',
        'due_date', 'points', 'weight', 'publish_at', 'visibility', 'rubric_json',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'publish_at' => 'datetime',
            'points' => 'float',
            'weight' => 'float',
            'rubric_json' => 'array',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('position')->orderBy('id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /** Posted already (not scheduled for later). */
    public function scopePublished(Builder $q): Builder
    {
        return $q->where(function ($w) {
            $w->whereNull('publish_at')->orWhere('publish_at', '<=', now());
        });
    }

    /** Scheduled for a future date/time. */
    public function scopeScheduled(Builder $q): Builder
    {
        return $q->whereNotNull('publish_at')->where('publish_at', '>', now());
    }

    public function scopeGraded(Builder $q): Builder
    {
        return $q->whereIn('kind', self::GRADED_KINDS);
    }

    public function isGraded(): bool
    {
        return in_array($this->kind, self::GRADED_KINDS, true);
    }

    public function label(): string
    {
        return ucfirst($this->kind);
    }

    /** "Quiz 6: Recursion" style heading used across the UI. */
    public function heading(): string
    {
        if ($this->kind === 'announcement') {
            return 'Announcement';
        }

        $title = (string) $this->title;

        return stripos($title, $this->label()) === 0 ? $title : $this->label() . ': ' . $title;
    }

    public function postedAt()
    {
        return $this->publish_at ?? $this->created_at;
    }

    public function submissionFor(int $userId): ?Submission
    {
        return $this->submissions->firstWhere('user_id', $userId);
    }

    public function turnedInCount(): int
    {
        return $this->submissions->filter(fn ($s) => $s->isComplete())->count();
    }

    public function averagePercent(): ?int
    {
        $p = $this->submissions->map(fn ($s) => $s->percent($this->points))->filter(fn ($v) => $v !== null);

        return $p->isEmpty() ? null : (int) round($p->avg());
    }
}
