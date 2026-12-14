<?php

use App\Packages\Tallkit\Showcase;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Exceptions;

// Migrates only in the tests that touch the database.
uses(LazilyRefreshDatabase::class);

test('the site pages render', function (string $uri) {
    $this->get($uri)->assertOk();
})->with(['/', '/components']);

// Every component of the docs, its live examples run: some list the seeded users. A live doc example
// that throws is reported and shown as code only, so the page would still answer 200.
test('every component page renders, with its live doc examples', function () {
    Exceptions::fake();
    $this->seed();

    foreach (Showcase::slugs() as $slug) {
        expect($this->get('/components/'.$slug)->status())->toBe(200, $slug);
    }

    Exceptions::assertNothingReported();
});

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
