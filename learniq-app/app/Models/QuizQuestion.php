<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $fillable = ['post_id', 'position', 'type', 'question', 'options', 'answer'];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'answer' => 'json',
        ];
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
