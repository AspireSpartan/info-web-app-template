<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\CommunityPhoto;
use App\Models\NewsItem;
use App\Models\Offer;
use App\Models\Official;
use App\Models\PartnerLogo;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'logos' => PartnerLogo::ordered()->get(),
            'news' => NewsItem::latestFirst()->limit(10)->get(),
            'announcements' => Announcement::latestFirst()->limit(60)->get(),
            'projects' => Project::latestFirst()->limit(2)->get(),
            'officials' => Official::ordered()->get(),
        ]);
    }

    public function about(): View
    {
        return view('site.about', [
            'offers' => Offer::ordered()->get(),
            'photos' => CommunityPhoto::ordered()->get(),
            'team' => TeamMember::ordered()->get(),
        ]);
    }
}
