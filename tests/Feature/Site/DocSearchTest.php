<?php

use App\Livewire\SiteSearch;
use App\Support\DocSearch;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;

// The component pages list the seeded users.
uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    $this->folder = storage_path('framework/testing/doc-search');
    File::deleteDirectory($this->folder);
    File::ensureDirectoryExists($this->folder);

    File::put($this->folder.'/README.md', "# Documentation\n\n## Guides\n\n- [Tables](tables.md): tables\n- [Export](export.md): files\n");
    File::put($this->folder.'/tables.md', "# Tables\n\nA table of rows.\n\n## Limits\n\nThe `max_search_length` option.\n\n```php\n## not a heading\n```\n\n### Export\n\nSee [the guide](export.md).\n");
    File::put($this->folder.'/export.md', "# Export\n\nRows as a file.\n\n## Chunks\n\nRows are read in chunks.\n");
});

afterEach(fn () => File::deleteDirectory($this->folder));

test('it finds the section holding the words, the titles first', function () {
    config(['products.laravel-datatable.docs' => $this->folder]);
    $hrefs = fn (string $query) => DocSearch::results('laravel-datatable', $query)->pluck('href')->all();

    expect($hrefs('max_search_length'))->toBe(['/docs/tables#limits'])
        ->and($hrefs('EXPORT'))->toBe(['/docs/export', '/docs/tables#export'])
        ->and($hrefs('export chunks'))->toBe(['/docs/export#chunks'])
        ->and($hrefs('nothing here'))->toBe([])
        ->and($hrefs('  '))->toBe([]);
});

test('the search shows the menu once it is opened, until something is typed, then the results', function () {
    config(['products.tallkit.docs' => base_path('vendor/datalogix/tallkit/docs')]);

    Livewire::test(SiteSearch::class)
        ->assertDontSee('/components/button', false)
        ->call('open')
        ->assertSee('/components/button', false)
        ->set('query', 'aria-activedescendant')
        ->assertSee('/components/command#accessibility', false)
        ->assertDontSee('href="/components/button"', false)
        ->set('query', '<script>zz')
        ->assertDontSee('<script>zz', false);
});

test('on a host no package claims, the search keeps to the package of the page and its path', function () {
    config(['products.laravel-datatable.docs' => $this->folder]);

    $html = $this->get('http://docs.test/laravel-datatable/docs/tables')->assertOk()->getContent();
    $snapshot = collect(Str::matchAll('/wire:snapshot="([^"]+)"/', $html))
        ->map(fn (string $snapshot) => html_entity_decode($snapshot, ENT_QUOTES))
        ->first(fn (string $snapshot) => json_decode($snapshot, true)['memo']['name'] === 'site-search');

    // What the browser sends when something is typed: its address doesn't name the package.
    $response = $this->withHeaders(['X-Livewire' => '1'])->postJson('http://docs.test'.parse_url(app('livewire')->getUpdateUri(), PHP_URL_PATH), [
        'components' => [['snapshot' => $snapshot, 'updates' => ['query' => 'chunks'], 'calls' => []]],
    ])->assertOk();

    expect($response->json('components.0.effects.html'))->toContain('href="/laravel-datatable/docs/export#chunks"');
});

test('every result in a guide opens a section the guide has', function () {
    foreach (collect(DocSearch::sections('laravel-datatable'))->groupBy(fn (array $section) => Str::before($section['href'], '#')) as $page => $sections) {
        $html = $this->get('http://laravel-datatable.test'.$page)->assertOk()->getContent();

        foreach ($sections->pluck('href')->filter(fn (string $href) => str_contains($href, '#')) as $href) {
            expect($html)->toContain('id="'.Str::after($href, '#').'"');
        }
    }
});
