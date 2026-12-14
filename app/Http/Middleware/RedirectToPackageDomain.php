<?php

namespace App\Http\Middleware;

use App\Support\Products;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * The pages under `/<package>` are for the hosts no package claims. On a package's domain
 * (tallkit.datalogix.com.br/tallkit/components) they go to the same page on the domain of theirs.
 */
class RedirectToPackageDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Products::ofHost() === null) {
            return $next($request);
        }

        $key = $request->segment(1);
        $query = $request->getQueryString();

        return redirect()->away(Products::url($key).Str::after($request->getPathInfo(), '/'.$key).($query ? '?'.$query : ''), 301);
    }
}
