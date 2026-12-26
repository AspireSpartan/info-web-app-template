<?php

namespace App\Enums;

enum ConcernPriority: string
{
    case Normal = 'normal';
    case Priority = 'priority';
    case Urgent = 'urgent';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function tone(): string
    {
        return match ($this) {
            self::Normal => 'gray',
            self::Priority => 'yellow',
            self::Urgent => 'red',
        };
    }
}
