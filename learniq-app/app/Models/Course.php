<?php

namespace App\Models;

use App\Services\GradingSystem;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['instructor_id', 'name', 'section', 'level', 'subject', 'room', 'code', 'color', 'grading_system', 'custom_grades'];

    protected function casts(): array
    {
        return ['custom_grades' => 'array'];
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps()->orderBy('name');
    }

    public function topics()
    {
        return $this->hasMany(Topic::class)->orderBy('name');
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /** Show a 0-100 percentage in this class's grading system (e.g. 85 => "8.5", "B", "85%"). */
    public function grade(?float $percent): string
    {
        return GradingSystem::format($percent, $this->grading_system, $this->custom_grades);
    }

    public function gradingLabel(): string
    {
        return GradingSystem::label($this->grading_system);
    }

    public static function generateCode(): string
    {
        do {
            $code = (string) random_int(1000000, 9999999);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function isTaughtBy(User $user): bool
    {
        return $this->instructor_id === $user->id;
    }

    public function hasStudent(User $user): bool
    {
        return $this->students()->where('users.id', $user->id)->exists();
    }
}
