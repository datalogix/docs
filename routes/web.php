<?php

use App\Http\Controllers\GithubWebhookController;
use App\Http\Controllers\SitemapController;
use App\Support\Products;
use Illuminate\Support\Facades\Route;

// Each package (config/products.php) on its own domains: its routes/packages/<package>.php, or its
// guides (routes/docs.php). The file is loaded once per domain, with `$key` the package's key.
foreach (Products::all() as $key => $product) {
    foreach ($product['domains'] as $domain) {
        Route::domain($domain)->group(function () use ($key, $product) {
            Route::get('/sitemap.xml', SitemapController::class)->defaults('product', $key);

            require base_path($product['routes'] ?? 'routes/docs.php');
        });
    }
}

// A push to a package's repository takes its docs at once, on any host (GithubWebhookController).
Route::post('/webhooks/github', GithubWebhookController::class);

// Any other host: the page that lists every package.
Route::view('/', 'site.hub');

// The paths a package had under the shared docs domain (its `paths`: /tallkit/components/badge) move to its
// own domain, keeping the rest of the path and the query string.
foreach (Products::all() as $key => $product) {
    foreach ($product['paths'] ?? [] as $path) {
        Route::get($path.'/{rest?}', fn (?string $rest = null) => redirect()->away(
            Products::url($key).'/'.$rest.(request()->getQueryString() ? '?'.request()->getQueryString() : ''),
            301,
        ))->where('rest', '.*');
    }
}
