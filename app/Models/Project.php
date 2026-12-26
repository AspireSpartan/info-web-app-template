<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use Searchable;

    protected const SEARCHABLE = ['title', 'site', 'scope', 'outcome'];

    protected $fillable = ['title', 'site', 'scope', 'outcome', 'image', 'url'];

    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('created_at')->orderByDesc('id');
    }
}
