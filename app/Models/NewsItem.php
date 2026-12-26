<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    use Searchable;

    protected const SEARCHABLE = ['title', 'author', 'url'];

    protected $fillable = ['title', 'author', 'date', 'url', 'picture', 'sponsored'];

    protected $casts = [
        'date' => 'date',
        'sponsored' => 'boolean',
        'views' => 'integer',
    ];

    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('date')->orderByDesc('id');
    }
}
