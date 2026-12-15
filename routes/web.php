<?php

use App\Http\Controllers\GithubWebhookController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\CachePage;
use App\Http\Middleware\RedirectToPackageDomain;
use App\Support\Products;
use Illuminate\Support\Facades\Route;

// Each package (config/products.php) on its own domains, and its plugins there under their path
// (/plugin/account): its routes/packages/<package>.php, or its guides (routes/docs.php). The file is loaded
// once per domain, with `$key` the product's key and `$base` what its paths start with (Products::base()):
// nothing here, but a plugin's path.
foreach (Products::all() as $key => $product) {
    $base = Products::path($key);

    foreach ($product['domains'] as $domain) {
        Route::domain($domain)->prefix($base)->middleware(CachePage::class)->group(function () use ($key, $product, $base) {
            if (! isset($product['parent'])) {
                Route::get('/sitemap.xml', SitemapController::class)->defaults('product', $key);
            }

            require base_path($product['routes'] ?? 'routes/docs.php');
        });
    }
}

// A push to a package's repository takes its docs at once, on any host (GithubWebhookController).
Route::post('/webhooks/github', GithubWebhookController::class);

// Any other host: the page that lists every package, each under its name (/tallkit/components/badge), its
// plugins under its path (/laravel-guardian/plugin/account).
Route::view('/', 'site.hub')->middleware(CachePage::class);

foreach (Products::all() as $key => $product) {
    $base = '/'.($product['parent'] ?? $key).Products::path($key);

    Route::prefix($base)->middleware([RedirectToPackageDomain::class, CachePage::class])->group(function () use ($key, $product, $base) {
        require base_path($product['routes'] ?? 'routes/docs.php');
    });

    // Its other names (its `paths`: /datatable/docs/export) go to its own, keeping the rest of the path and
    // the query string.
    foreach ($product['paths'] ?? [] as $path) {
        Route::get($path.'/{rest?}', fn (string $rest = '') => redirect()->away(
            rtrim(Products::url($key).'/'.$rest, '/').(request()->getQueryString() ? '?'.request()->getQueryString() : ''),
            301,
        ))->where('rest', '.*');
    }
}
