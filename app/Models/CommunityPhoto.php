<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;

class CommunityPhoto extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['title'];

    protected $fillable = ['title', 'image'];
}
