<?php

use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/product-pages');
    File::deleteDirectory($this->folder);
    File::ensureDirectoryExists($this->folder);
    config(['products.laravel-datatable.docs' => $this->folder]);

    File::put($this->folder.'/README.md', "# Documentation\n\n## Getting started\n\n- [Introduction](introduction.md): what it does\n- [Installation](installation.md): Composer\n");
    File::put($this->folder.'/introduction.md', "# Introduction\n\nServer-driven data tables.\n\n## Features\n\nSee [Installation](installation.md#package).\n");
    File::put($this->folder.'/installation.md', "# Installation\n\n## Package\n\n```bash\ncomposer require datalogix/laravel-datatable\n```\n");
});

afterEach(fn () => File::deleteDirectory($this->folder));

test('a product answers on its domain with its own docs, menu and brand', function () {
    $html = $this->get('http://laravel-datatable.test/docs/introduction')->assertOk()->getContent();

    expect($html)->toContain('<title>Introduction · Laravel Datatable</title>')
        ->toContain('Server-driven data tables.')
        ->toContain('href="/docs/installation#package"')
        ->toContain('href="https://github.com/datalogix/laravel-datatable"')
        ->toContain('Getting started')
        ->not->toContain('href="/components"');
});

test('the docs of a product go to its first page', function () {
    $this->get('http://laravel-datatable.test/docs')->assertRedirect('/docs/introduction');
});

test('a product with a home of its own shows it, linking to its guides', function () {
    $this->get('http://laravel-datatable.test/')
        ->assertOk()
        ->assertSee('run on the server')
        ->assertSee('composer require datalogix/laravel-datatable')
        ->assertSee('href="/docs/column-types"', false)
        ->assertSee('href="/docs/introduction"', false);
});

test('a product without a home of its own goes to its first page', function () {
    config(['products.laravel-datatable.routes' => null]);
    app('router')->setRoutes(new RouteCollection);
    require base_path('routes/web.php');

    $this->get('http://laravel-datatable.test/')->assertRedirect('/docs/introduction');
});

test('a product shows only its own docs', function (string $slug) {
    $this->get('http://laravel-datatable.test/docs/'.$slug)->assertNotFound();
})->with(['missing', 'README']);

test('a product without docs has no home', function () {
    File::deleteDirectory($this->folder);

    $this->get('http://laravel-datatable.test/')->assertNotFound();
});

test('every public domain of a product answers, and any other host is TALLKit', function () {
    $this->get('https://laravel-datatable.datalogix.com.br/docs/installation')->assertOk()->assertSee('Laravel Datatable');
    $this->get('http://tallkit.test/docs/installation')->assertOk()->assertSee('TALLKit');
});

test('any host no package claims lists every package, linking each to its site', function () {
    $this->get('http://docs.test/')
        ->assertOk()
        ->assertSee('Datalogix packages')
        ->assertSee('href="http://tallkit.test"', false)
        ->assertSee('href="http://laravel-datatable.test"', false)
        ->assertSee('composer require datalogix/laravel-datatable');

    $this->get('http://docs.test/docs/introduction')->assertNotFound();
});

test('every page can switch package, and go back to the list when its address is set', function () {
    config(['app.hub_url' => 'http://docs.test']);

    $html = $this->get('http://laravel-datatable.test/docs/introduction')->assertOk()->getContent();

    expect($html)->toContain('data-site-packages')
        ->toContain('href="http://tallkit.test"')
        ->toContain('href="http://docs.test"');

    config(['app.hub_url' => null]);

    expect($this->get('/docs/installation')->assertOk()->getContent())
        ->toContain('href="http://laravel-datatable.test"')
        ->not->toContain('All packages');
});

test('a page links to its public address and to its doc on GitHub', function () {
    $html = $this->get('http://laravel-datatable.test/docs/installation')->assertOk()->getContent();

    expect($html)->toMatch('#rel="canonical"\s+href="https://laravel-datatable\.datalogix\.com\.br/docs/installation"#')
        ->toContain('href="https://github.com/datalogix/laravel-datatable/edit/main/docs/installation.md"');
});

test('the sitemap lists the pages of the product on its public domain', function () {
    $this->get('http://laravel-datatable.test/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee('<loc>https://laravel-datatable.datalogix.com.br/</loc>', false)
        ->assertSee('<loc>https://laravel-datatable.datalogix.com.br/docs/installation</loc>', false)
        ->assertDontSee('tallkit');
});
