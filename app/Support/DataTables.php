<?php

namespace App\Support;

/** The tables that hold the site's own data, without sessions, caches and such. */
class DataTables
{
    public const SAMPLED = [
        'news_items', 'blog_posts', 'projects', 'announcements', 'officials', 'offers', 'community_photos',
        'team_members', 'partner_logos', 'links',
        'business_permits', 'cedula_applications', 'concerns', 'contact_messages',
    ];

    public const ALL = ['users', 'page_contents', ...self::SAMPLED];
}
