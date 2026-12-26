<?php

namespace App\Support;

use App\Enums\RequestType;

/** The entries of the admin menu, shared by the desktop and phone versions. */
class AdminMenu
{
    /** @return array<string, string|array<string, string>> text => address, or text => list of these */
    public static function items(): array
    {
        $requests = [];

        foreach (RequestType::cases() as $type) {
            $requests[$type->plural()] = route('admin.requests.index', $type);
        }

        $pages = [];

        foreach (config('content') as $page => $settings) {
            $pages[$settings['label']] = route('admin.content.edit', $page);
        }

        return [
            'Dashboard' => route('admin.dashboard'),
            'Requests' => $requests,
            'News' => [
                'News' => route('admin.news.index'),
                'Articles' => route('admin.blog.index'),
                'Projects' => route('admin.projects.index'),
                'Announcements' => route('admin.announcements.index'),
            ],
            'Page texts' => $pages,
            'Page lists' => [
                'Public officials' => route('admin.officials.index'),
                'What we offer' => route('admin.offers.index'),
                'Community photos' => route('admin.community-photos.index'),
                'Team' => route('admin.team.index'),
                'Partner logos' => route('admin.partner-logos.index'),
                'Footer links' => route('admin.links.index'),
            ],
        ];
    }
}
