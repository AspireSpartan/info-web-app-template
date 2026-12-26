<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Scripts may only come from this site. Alpine needs 'unsafe-eval' to read
     * the x-... attributes. Pictures may come from any https address.
     */
    private const POLICY = "default-src 'self'; script-src 'self' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; "
        ."img-src 'self' data: blob: https:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // "npm run dev" serves scripts from another port, and Laravel's error
        // page for developers has scripts inside it.
        if (! Vite::isRunningHot() && ! ($response->isServerError() && config('app.debug'))) {
            $response->headers->set('Content-Security-Policy', self::POLICY);
        }

        return $response;
    }
}
