<?php

use App\Support\Showcase;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Exceptions;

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
// A live doc example that throws is reported and shown as code only: the page still answers 200.
test('every component page renders, with its live doc examples', function (string $slug) {
    Exceptions::fake();

    $this->get('/components/'.$slug)->assertOk();

    Exceptions::assertNothingReported();
})->with(array_values(array_diff(
    array_map(
        fn (string $path) => basename($path, '.blade.php'),
        glob(dirname(__DIR__, 2).'/resources/views/pages/*.blade.php'),
    ),
    PAGES_WITH_USERS,
)));

test('the pages that list users render', function (string $slug) {
    Exceptions::fake();
    $this->seed();

    $this->get('/components/'.$slug)->assertOk();

    Exceptions::assertNothingReported();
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

test('a guide url shows only a guide: a component goes to its page, anything else is not found', function () {
    $this->get('/docs/installation')->assertOk();
    $this->get('/docs/button')->assertRedirect('/components/button')->assertStatus(301);
    $this->get('/docs/missing')->assertNotFound();
});
