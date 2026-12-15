<?php

use App\Packages\Tallkit\Showcase;
use App\Support\DocSearch;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Str;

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

    $sections = collect(DocSearch::sections('tallkit'))->pluck('href')->groupBy(fn (string $href) => Str::before($href, '#'));

    foreach (Showcase::slugs() as $slug) {
        $response = $this->get('/components/'.$slug);

        expect($response->status())->toBe(200, $slug);

        // Where the search's results open.
        foreach ($sections->get('/components/'.$slug, collect())->filter(fn (string $href) => str_contains($href, '#')) as $href) {
            expect(str_contains($response->getContent(), 'id="'.Str::after($href, '#').'"'))->toBeTrue($href);
        }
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

test('under /tallkit, on a host no package claims, the pages link to each other there and the switcher to each package\'s domain', function () {
    $this->seed();

    foreach (['', '/components', '/docs/blaze', '/docs/installation', '/components/button', '/components/fetchable'] as $page) {
        $html = $this->get('http://docs.test/tallkit'.$page)->assertOk()->getContent();

        expect($html)->toContain('href="/tallkit/components"')
            ->not->toContain('href="/components')
            ->not->toContain('href="/docs/')
            ->toContain('href="http://laravel-datatable.test"')
            ->not->toContain('href="/laravel-datatable"');
    }

    $this->get('http://docs.test/tallkit/docs/button')->assertRedirect('/tallkit/components/button')->assertStatus(301);
});

test('what the examples fetch answers at its fixed address on every host', function (string $host) {
    $this->get($host.'/api/items')->assertOk()->assertJsonCount(3);
    $this->get($host.'/reports/sales', ['referer' => $host.'/components/chartjs'])->assertOk()->assertJsonPath('type', 'bar');
})->with(['http://tallkit.test', 'http://docs.test']);
