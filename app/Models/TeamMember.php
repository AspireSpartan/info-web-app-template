<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasSortOrder, Searchable;

    protected const SEARCHABLE = ['name', 'role'];

    protected $fillable = ['name', 'role', 'description', 'image', 'social_links'];

    protected $casts = ['social_links' => 'array'];
}
