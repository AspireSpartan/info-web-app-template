<?php

namespace App\Models;

use App\Enums\LinkGroup;
use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['title', 'url'];

    protected $fillable = ['group', 'title', 'url', 'icon'];

    protected $casts = ['group' => LinkGroup::class];

    public function siblings(): Builder
    {
        return static::query()->where('group', $this->group);
    }
}
