<?php

namespace App\Providers;

use App\Support\SiteContent;
use App\Support\SupabaseSafety;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteContent::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('lookups', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        // Anything else in these places is a "not found" page, not a database error.
        foreach (['newsItem', 'blogPost', 'project', 'record', 'message'] as $id) {
            Route::pattern($id, '[0-9]{1,18}');
        }

        Event::listen(MigrationsEnded::class, SupabaseSafety::class);
    }
}
