<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use Searchable;

    protected const SEARCHABLE = ['title', 'category', 'office', 'content'];

    protected $fillable = ['title', 'category', 'office', 'date', 'content', 'is_new'];

    protected $casts = [
        'date' => 'date',
        'is_new' => 'boolean',
    ];

    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('date')->orderByDesc('id');
    }
}
