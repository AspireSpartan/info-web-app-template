<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use Searchable;

    protected const SEARCHABLE = ['name', 'email', 'subject', 'message'];

    protected $fillable = ['name', 'email', 'subject', 'message'];

    protected $casts = ['read_at' => 'datetime'];

    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function markAsRead(bool $read = true): void
    {
        $this->forceFill(['read_at' => $read ? ($this->read_at ?? now()) : null])->save();
    }
}
