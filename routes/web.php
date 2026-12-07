<?php

use App\Support\ComponentDocs;
use App\Support\Showcase;
use Illuminate\Support\Facades\Route;

Route::view('/', 'site.home')->name('home');
Route::view('/components', 'site.components')->name('components');

foreach (Showcase::slugs() as $slug) {
    Route::livewire('/components/'.$slug, 'pages::'.$slug);
}

Route::redirect('/docs', '/docs/introduction');

Route::view('/docs/blaze', 'site.blaze')->name('blaze');

// A component's doc is a component page, with its live examples and reference.
Route::get('/docs/{slug}', fn (string $slug) => Showcase::isGuide($slug)
    ? view('site.guide', ['slug' => $slug, 'guide' => ComponentDocs::guide($slug) ?? abort(404)])
    : (Showcase::slugs()->contains($slug) ? redirect('/components/'.$slug, 301) : abort(404))
)->where('slug', '[\w-]+')->name('guide');

Route::get('/apexcharts-response', fn () => response()->json(['chart' => ['type' => 'line', 'height' => 200, 'animations' => ['enabled' => false]], 'series' => [['name' => 'F', 'data' => [request('n', 1), 2, 3]]]]));
Route::get('/apexcharts-frappe-response', fn () => response()->json(['type' => 'bar', 'data' => ['labels' => ['x', 'y'], 'datasets' => [['name' => 'A', 'values' => [1, 2]]]]]));
Route::get('/chartjs-response', fn () => response()->json(['type' => 'pie', 'data' => ['labels' => ['x', 'y'], 'datasets' => [['data' => [1, 2]]]]]));
Route::get('/fetchable-response', fn () => response()->json(['message' => 'Hello World']));
