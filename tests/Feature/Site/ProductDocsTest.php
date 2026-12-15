<?php

use App\Support\ProductDocs;
use App\Support\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/product-docs');
    File::deleteDirectory($this->folder);
    File::ensureDirectoryExists($this->folder);
    config(['products.laravel-datatable.docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

/**
 * @param  array<string, string>  $files
 */
function productDocs(array $files): void
{
    foreach ($files as $name => $contents) {
        File::put(test()->folder.'/'.$name, $contents);
    }
}

test('the menu follows docs/README.md, one group per heading, skipping pages that do not exist', function () {
    productDocs([
        'README.md' => "# Documentation\n\nSome text.\n\n## Getting started\n\n- [Introduction](introduction.md): what it does, with [a link](x.md)\n- [Missing](missing.md): not there\n\n## Guides\n\n- [Columns](columns.md): column `types`\n",
        'introduction.md' => "# Introduction\n",
        'columns.md' => "# Columns\n",
    ]);

    $menu = ProductDocs::menu('laravel-datatable');

    expect(array_keys($menu))->toBe(['Getting started', 'Guides'])
        ->and($menu['Getting started']->all())->toBe([
            ['slug' => 'introduction', 'label' => 'Introduction', 'href' => '/docs/introduction', 'description' => 'what it does, with a link'],
        ])
        ->and($menu['Guides']->first()['description'])->toBe('column types')
        ->and(ProductDocs::firstHref('laravel-datatable'))->toBe('/docs/introduction')
        ->and(ProductDocs::siblings('laravel-datatable', '/docs/introduction'))->toBe([null, $menu['Guides']->first()])
        ->and(ProductDocs::siblings('laravel-datatable', '/docs/other'))->toBe([null, null]);
});

test('without docs/README.md every doc is listed A-Z by its title', function () {
    productDocs(['zeta.md' => "# Alpha\n", 'alpha.md' => "No title\n"]);

    expect(ProductDocs::menu('laravel-datatable')['Docs']->pluck('label')->all())->toBe(['Alpha', 'Alpha'])
        ->and(ProductDocs::menu('laravel-datatable')['Docs']->pluck('slug')->all())->toBe(['alpha', 'zeta']);
});

test('a folder without docs has an empty menu and no first page', function () {
    expect(ProductDocs::menu('laravel-datatable'))->toBe([])
        ->and(ProductDocs::firstHref('laravel-datatable'))->toBeNull();
});

test('only a doc of the folder is a guide: not the index, nor a path', function () {
    productDocs(['README.md' => "# Index\n", 'tables.md' => "# Tables\n"]);

    expect(ProductDocs::exists('laravel-datatable', 'tables'))->toBeTrue()
        ->and(ProductDocs::exists('laravel-datatable', 'README'))->toBeFalse()
        ->and(ProductDocs::exists('laravel-datatable', '../tables'))->toBeFalse()
        ->and(ProductDocs::guide('laravel-datatable', 'missing'))->toBeNull();
});

test('a guide has its title and intro apart from the body', function () {
    productDocs(['tables.md' => "# Tables\n\nA table is a method.\n\n## Rendering\n\n```blade\n<x-datatable />\n```\n"]);

    $guide = ProductDocs::guide('laravel-datatable', 'tables');

    expect($guide['title'])->toBe('Tables')
        ->and(trim($guide['intro']))->toBe('<p>A table is a method.</p>')
        ->and($guide['html'])->toContain('<h2 id="rendering">Rendering</h2>')
        ->and($guide['html'])->toContain('&lt;x-datatable /&gt;');
});

test('a doc in a subfolder is found by its name, and the index links it by its path', function () {
    File::ensureDirectoryExists($this->folder.'/columns');
    productDocs([
        'README.md' => "# Documentation\n\n## Columns\n\n- [Column types](columns/column-types.md): every type\n",
        'columns/column-types.md' => "# Column types\n\nEvery type.\n\n## Badge\n\nSee [state](../tables/state.md).\n",
    ]);

    expect(ProductDocs::exists('laravel-datatable', 'column-types'))->toBeTrue()
        ->and(ProductDocs::path('laravel-datatable', 'column-types'))->toBe($this->folder.'/columns/column-types.md')
        ->and(ProductDocs::menu('laravel-datatable')['Columns']->pluck('href')->all())->toBe(['/docs/column-types'])
        ->and(ProductDocs::guide('laravel-datatable', 'column-types')['html'])->toContain('href="/docs/state"');
});

test('a live block can fold its code: ```php live collapsed', function () {
    productDocs(['tables.md' => "# Tables\n\nA table.\n\n## Open\n\n```php live\n\$open = 1;\n```\n\n## Folded\n\n```php live collapsed\n\$folded = 1;\n```\n"]);

    $guide = ProductDocs::guide('laravel-datatable', 'tables');
    $ids = array_flip($guide['live']);

    expect($guide['live'])->toHaveCount(2)
        ->and($guide['collapsed'])->toBe([$ids["\$folded = 1;\n"] => true])
        ->and($guide['html'])->not->toContain('collapsed');
});

test('links to docs become site pages, on this product or on the product that owns the repository', function (string $link, string $url) {
    expect(ProductDocs::links('laravel-datatable', "[x]({$link})"))->toBe("[x]({$url})");
})->with([
    'a doc of the product' => ['columns.md', '/docs/columns'],
    'with its anchor' => ['columns.md#editable-cells', '/docs/columns#editable-cells'],
    'its own GitHub link' => ['https://github.com/datalogix/laravel-datatable/blob/main/docs/state.md', '/docs/state'],
    'a TALLKit component' => ['https://github.com/datalogix/tallkit/blob/main/docs/table.md', 'http://tallkit.test/components/table'],
    'a TALLKit guide' => ['https://github.com/datalogix/tallkit/blob/main/docs/installation.md#styles', 'http://tallkit.test/docs/installation#styles'],
    'another repository' => ['https://github.com/someone/else/blob/main/docs/x.md', 'https://github.com/someone/else/blob/main/docs/x.md'],
    'a doc in another folder' => ['../tables/state.md#the-url', '/docs/state#the-url'],
    'a GitHub link into a folder' => ['https://github.com/datalogix/tallkit/blob/main/docs/components/table.md', 'http://tallkit.test/components/table'],
    'outside the docs' => ['../README.md', '../README.md'],
    'a web page' => ['https://laravel.com/docs/scout', 'https://laravel.com/docs/scout'],
]);

test('a link to a doc of another documented product goes to its site', function () {
    config(['products.laravel-guardian' => ['name' => 'Guardian', 'repository' => 'datalogix/laravel-guardian', 'domains' => ['laravel-guardian.datalogix.com.br']]]);

    expect(ProductDocs::links('laravel-datatable', '[x](https://github.com/datalogix/laravel-guardian/blob/main/docs/login.md)'))
        ->toBe('[x](https://laravel-guardian.datalogix.com.br/docs/login)');
});

test('a product\'s address keeps to the kind of host of the page: its public domain, or the local one', function () {
    expect(Products::url('laravel-datatable'))->toBe('http://laravel-datatable.test');

    $this->app->instance('request', Request::create('https://tallkit.datalogix.com.br/'));
    expect(Products::url('laravel-datatable'))->toBe('https://laravel-datatable.datalogix.com.br');

    $this->app->instance('request', Request::create('http://tallkit.test:8080/'));
    expect(Products::url('laravel-datatable'))->toBe('http://laravel-datatable.test:8080')
        ->and(Products::url('missing'))->toBeNull();
});

test('the product of a page is the one claiming its host or named by its path, none for the page listing them all', function (string $url, ?string $product) {
    $this->app->instance('request', Request::create($url));

    expect(Products::current())->toBe($product);
})->with([
    ['http://tallkit.test/', 'tallkit'],
    ['https://TALLKIT.datalogix.com.br/', 'tallkit'],
    ['https://laravel-datatable.datalogix.com.br/docs/tables', 'laravel-datatable'],
    ['http://docs.test/', null],
    ['http://docs.test/tallkit/components', 'tallkit'],
    ['http://laravel-datatable.test/tallkit', 'laravel-datatable'],
    ['http://docs.test/missing', null],
    ['http://laravel-guardian.test/plugin/account/docs/introduction', 'laravel-guardian-account'],
    ['http://docs.test/laravel-guardian/plugin/account', 'laravel-guardian-account'],
    ['http://laravel-guardian.test/plugin/missing', 'laravel-guardian'],
    ['http://docs.test/laravel-guardian-account', null],
]);

test('on a host no product claims, the links to docs go to each product\'s path', function () {
    $this->app->instance('request', Request::create('http://docs.test/laravel-datatable/docs/tables'));

    expect(ProductDocs::links('laravel-datatable', '[x](columns.md#types) [y](https://github.com/datalogix/tallkit/blob/main/docs/table.md)'))
        ->toBe('[x](/laravel-datatable/docs/columns#types) [y](/tallkit/components/table)')
        ->and(Products::url('tallkit'))->toBe('/tallkit');
});
