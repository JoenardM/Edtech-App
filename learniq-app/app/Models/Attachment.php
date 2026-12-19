<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['post_id', 'kind', 'name', 'path', 'url'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function href(): ?string
    {
        if ($this->kind === 'link') {
            return $this->url;
        }

        return $this->path ? route('attachments.download', $this) : null;
    }
}
