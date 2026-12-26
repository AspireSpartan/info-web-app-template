<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('site.news', [
            'news' => NewsItem::latestFirst()->paginate(config('site.per_page.site')),
        ]);
    }

    /** Counts one view per visitor, then goes to the article. */
    public function open(Request $request, NewsItem $newsItem): RedirectResponse
    {
        abort_if($newsItem->url === null, 404);

        $seen = $request->session()->get('seen_news', []);

        if (! in_array($newsItem->id, $seen, true)) {
            NewsItem::withoutTimestamps(fn () => $newsItem->increment('views'));
            $request->session()->put('seen_news', [...$seen, $newsItem->id]);
        }

        return redirect()->away($newsItem->url);
    }
}
