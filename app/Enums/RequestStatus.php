<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum RequestStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Approved = 'approved';
    case Done = 'done';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return Str::headline($this->value);
    }

    /** The color name that <x-ui.badge> understands. */
    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'yellow',
            self::InProgress => 'blue',
            self::Rejected => 'red',
            default => 'green',
        };
    }
}
