<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;

class PartnerLogo extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['name'];

    protected $fillable = ['name', 'image'];
}
