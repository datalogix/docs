<?php

use App\Support\Showcase;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

// Migrates only in the tests that touch the database.
uses(LazilyRefreshDatabase::class);

/**
 * Pages that list users from the database, so they need it seeded.
 */
const PAGES_WITH_USERS = ['main', 'pagination', 'table'];

test('the site pages render', function (string $uri) {
    $this->get($uri)->assertOk();
})->with(['/', '/components']);

// Datasets are built before the app boots, so the slugs come from the directory, not from Showcase.
test('every component page renders', function (string $slug) {
    $this->get('/components/'.$slug)->assertOk();
})->with(array_values(array_diff(
    array_map(
        fn (string $path) => basename($path, '.blade.php'),
        glob(dirname(__DIR__, 2).'/resources/views/pages/*.blade.php'),
    ),
    PAGES_WITH_USERS,
)));

test('the pages that list users render', function (string $slug) {
    $this->seed();

    $this->get('/components/'.$slug)->assertOk();
})->with(PAGES_WITH_USERS);

test('every guide renders', function () {
    foreach (Showcase::guides()->pluck('href') as $href) {
        expect($this->get($href)->status())->toBe(200, $href);
    }
});

test('a component page has its summary as the meta description', function () {
    $html = $this->get('/components/button')->assertOk()->getContent();

    expect($html)->toMatch('/<meta\s+name="description"\s+content="A button for an action/');
});
