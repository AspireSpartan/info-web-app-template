<?php

namespace App\Enums;

/** The three lists of links in the footer. */
enum LinkGroup: string
{
    case Social = 'social';
    case About = 'about';
    case Government = 'government';

    public function label(): string
    {
        return match ($this) {
            self::Social => 'Social links (round icons)',
            self::About => 'About column',
            self::Government => 'Government links',
        };
    }
}
