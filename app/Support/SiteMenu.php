<?php

namespace App\Support;

use App\Enums\RequestType;

/** The entries of the public menu, shared by the desktop and phone versions. */
class SiteMenu
{
    /** @return array<string, string|array<string, string>> text => address, or text => list of these */
    public static function items(): array
    {
        $services = [];

        foreach (RequestType::enabled() as $type) {
            $services[$type->label()] = route('services.create', $type);
        }

        $home = route('home');

        return [
            'Home' => [
                'Home page' => $home,
                'Latest News' => "$home#news",
                'Announcements' => "$home#announcements",
                'Projects' => "$home#projects",
                'Officials' => "$home#officials",
            ],
            'Services' => [...$services, 'Track a Request' => route('services.track')],
            'Blog' => [
                'Latest Articles' => route('blog.index'),
                'News' => route('news.index'),
                'Projects' => route('projects.index'),
            ],
            'About Us' => route('about'),
            'Contact Us' => route('contact'),
        ];
    }
}
