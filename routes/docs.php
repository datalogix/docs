<?php

// A package's guides, read from its docs/ (ProductDocs): the routes of a package that names no `routes`
// of its own in config/products.php. Loaded once per domain of the package by routes/web.php, with
// `$key` the package's key.

use App\Support\ProductDocs;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect(ProductDocs::firstHref($key) ?? abort(404)));
Route::get('/docs', fn () => redirect(ProductDocs::firstHref($key) ?? abort(404)));

Route::get('/docs/{slug}', function (string $slug) use ($key) {
    $guide = ProductDocs::guide($key, $slug) ?? abort(404);

    return view('site.product-guide', ['product' => $key, 'guide' => $guide, 'live' => ProductDocs::liveExamples($key, $guide)]);
})->where('slug', '[\w-]+');
