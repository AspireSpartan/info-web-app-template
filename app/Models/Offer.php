<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['title', 'description'];

    protected $fillable = ['title', 'description', 'icon', 'image'];
}
