<?php

namespace App\Http\Middleware;

use App\Support\PageCache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves a page of a package's site from PageCache, rendered once per version of its docs and of the app.
 */
class CachePage
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! PageCache::applies($request)) {
            return $next($request);
        }

        return PageCache::get($request) ?? $next($request);
    }

    /**
     * Keeps the page as it was sent, after what adds the scripts to it on its way out (RequestHandled).
     */
    public function terminate(Request $request, Response $response): void
    {
        if (PageCache::applies($request)) {
            PageCache::put($request, $response);
        }
    }
}
