<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = ['post_id', 'user_id', 'score', 'turned_in_at'];

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'turned_in_at' => 'datetime',
            'answers' => 'array',
        ];
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Score as a 0-100 percentage, or null when not graded / no points set. */
    public function percent(?float $points = null): ?float
    {
        $points ??= $this->post?->points;

        if ($this->score === null || !$points) {
            return null;
        }

        return round($this->score / $points * 100, 1);
    }

    public function isComplete(): bool
    {
        return $this->score !== null || $this->turned_in_at !== null;
    }
}
