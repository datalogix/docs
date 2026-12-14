<?php

// TALLKit's pages: the showcase (home, components index, one page per component) and its guides. Loaded
// by routes/web.php once per TALLKit domain and once under /tallkit (`$base`), so the routes carry no
// names (a name can only belong to one route). What its live examples fetch is in tallkit-examples.php.

use App\Packages\Tallkit\Showcase;
use App\Support\ProductDocs;
use Illuminate\Support\Facades\Route;

Route::view('/', 'packages.tallkit.home');
Route::view('/components', 'packages.tallkit.components');

// A component page is its doc: its examples (live when they can be) and its reference.
foreach (Showcase::slugs() as $slug) {
    Route::view('/components/'.$slug, 'packages.tallkit.component', ['slug' => $slug]);
}

Route::redirect('/docs', $base.'/docs/introduction');

Route::view('/docs/blaze', 'packages.tallkit.blaze');

// A component's doc is a component page, with its live examples and reference.
Route::get('/docs/{slug}', fn (string $slug) => Showcase::isGuide($slug)
    ? view('site.product-guide', [
        'product' => 'tallkit',
        'guide' => $guide = ProductDocs::guide('tallkit', $slug) ?? abort(404),
        'live' => ProductDocs::liveExamples('tallkit', $guide),
    ])
    : (Showcase::slugs()->contains($slug) ? redirect($base.'/components/'.$slug, 301) : abort(404))
)->where('slug', '[\w-]+');
