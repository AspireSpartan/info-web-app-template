<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['name', 'position'];

    protected $fillable = ['name', 'position', 'picture', 'icon'];
}
