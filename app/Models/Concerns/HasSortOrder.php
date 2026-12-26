<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/** Lists that an admin arranges by hand. New rows go to the end. */
trait HasSortOrder
{
    protected static function bootHasSortOrder(): void
    {
        static::creating(function (self $model) {
            $model->sort_order ??= $model->siblings()->max('sort_order') + 1;
        });
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /** The rows that this one is arranged among. */
    public function siblings(): Builder
    {
        return static::query();
    }

    public function move(string $direction): void
    {
        DB::transaction(function () use ($direction) {
            $ids = $this->siblings()->ordered()->lockForUpdate()->pluck('id')->all();
            $from = array_search($this->id, $ids, true);
            $to = $direction === 'up' ? $from - 1 : $from + 1;

            if (! isset($ids[$to])) {
                return;
            }

            [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

            foreach ($ids as $position => $id) {
                static::whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });
    }
}
