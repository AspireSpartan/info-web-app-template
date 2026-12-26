<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use Searchable;

    protected const SEARCHABLE = ['title', 'content', 'author'];

    protected $fillable = ['title', 'content', 'image', 'author', 'author_title', 'author_image', 'published_at'];

    protected $casts = ['published_at' => 'date'];

    /** Posts with a later date stay hidden until that day. */
    public function scopePublished(Builder $query): void
    {
        $query->whereDate('published_at', '<=', today());
    }

    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function isPublished(): bool
    {
        return $this->published_at->lessThanOrEqualTo(today());
    }
}
