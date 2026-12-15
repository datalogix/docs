<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

/**
 * Whole pages of a package's site, kept compressed by their address until its docs are downloaded again
 * (docs:pull replaces the folder) or a deploy changes the app. The CSRF token of the visitor who rendered
 * a page is replaced by the current one, so its forms and Livewire examples still answer. A package whose
 * examples show data visitors change (Site::cachesPages) is always rendered.
 */
class PageCache
{
    public static function applies(Request $request): bool
    {
        $product = Products::current();

        return $request->isMethod('GET')
            && ! app()->isLocal()
            && $request->getQueryString() === null
            && $request->hasSession()
            && ! $request->session()->has('errors')
            && ! $request->session()->hasOldInput()
            && ($product === null || Products::site($product)->cachesPages());
    }

    public static function get(Request $request): ?BaseResponse
    {
        $cached = Cache::get(static::key($request));

        if (! is_array($cached) || ($cached['version'] ?? null) !== static::version()) {
            return null;
        }

        $content = str_replace($cached['token'], $request->session()->token(), (string) gzinflate($cached['content']));

        return new Response($content, 200, ['Content-Type' => $cached['type']]);
    }

    public static function put(Request $request, BaseResponse $response): void
    {
        $content = $response->getContent();
        $type = (string) $response->headers->get('Content-Type');

        if (! $response->isOk() || ! is_string($content) || ! preg_match('/^text\/html|xml/', $type) || ! $request->hasSession()) {
            return;
        }

        Cache::forever(static::key($request), [
            'version' => static::version(),
            'token' => $request->session()->token(),
            'type' => $type,
            'content' => gzdeflate($content),
        ]);
    }

    protected static function key(Request $request): string
    {
        return 'page:'.md5($request->getSchemeAndHttpHost().$request->getPathInfo());
    }

    /**
     * Changes when the docs of the page's package are downloaded again, or a deploy installs the dependencies
     * or builds the assets again.
     */
    protected static function version(): string
    {
        $product = Products::current();

        return once(fn () => implode(':', [
            $product ? DocFiles::stamp(Products::site($product)->folder()) : '',
            @filemtime(base_path('vendor/composer/autoload_static.php')),
            @filemtime(public_path('build/manifest.json')),
            filemtime(__FILE__),
        ]));
    }
}
