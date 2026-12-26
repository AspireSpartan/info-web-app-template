<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        return view('site.blog.index', [
            'search' => $search,
            'posts' => BlogPost::published()->search($search)->latestFirst()
                ->paginate(config('site.per_page.site'))
                ->withQueryString(),
        ]);
    }

    public function show(BlogPost $blogPost): View
    {
        abort_unless($blogPost->isPublished(), 404);

        return view('site.blog.show', [
            'post' => $blogPost,
            'more' => BlogPost::published()->whereKeyNot($blogPost->id)->latestFirst()->limit(3)->get(),
        ]);
    }
}
