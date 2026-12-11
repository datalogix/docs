<?php

use App\Packages\LaravelDatatable\LiveExamples;
use App\Packages\LaravelDatatable\PostSeeder;
use App\Support\ProductDocs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

// The package's own docs (`docs` in config/products.php: `php artisan docs:pull`, or a local clone with
// LARAVEL_DATATABLE_DOCS_PATH): every ```php live block of every page runs as a table. A block that
// fails is reported and shows as code only, which a visitor wouldn't notice: this test does.
test('every live example of the Laravel Datatable docs runs', function () {
    $this->seed(PostSeeder::class);
    Exceptions::fake();

    $failures = collect(ProductDocs::menu('laravel-datatable'))
        ->flatten(1)
        ->map(function (array $page) {
            $blocks = count(ProductDocs::guide('laravel-datatable', $page['slug'])['live'] ?? []);
            $html = $this->get('http://laravel-datatable.test'.$page['href'])->assertOk()->getContent();
            $running = substr_count($html, 'data-live-example');

            return $running === $blocks ? null : "{$page['slug']}: {$running} of {$blocks} live examples run";
        })
        ->filter()
        ->values()
        ->all();

    expect($failures)->toBe([]);
    Exceptions::assertNothingReported();
})->skip(
    fn () => ! LiveExamples::available() || ! File::exists(ProductDocs::folder('laravel-datatable').'/README.md'),
    'needs datalogix/laravel-datatable and its docs (php artisan docs:pull)',
);
