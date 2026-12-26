<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Adds ->search($words). The model names its columns in SEARCHABLE. */
trait Searchable
{
    public function scopeSearch(Builder $query, ?string $words): void
    {
        $words = trim((string) $words);

        if ($words === '') {
            return;
        }

        // whereLike ignores upper and lower case on every database.
        $query->where(function (Builder $query) use ($words) {
            foreach (static::SEARCHABLE as $column) {
                $query->orWhereLike($column, "%{$words}%");
            }
        });
    }
}
