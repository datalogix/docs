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

test('any host no package claims lists every package, linking each to its own domain', function () {
    $this->get('http://docs.test/')
        ->assertOk()
        ->assertSee('Datalogix packages')
        ->assertSee('href="http://tallkit.test"', false)
        ->assertSee('href="http://laravel-datatable.test"', false)
        ->assertSee('composer require datalogix/laravel-datatable');

    $this->get('http://docs.test/docs/introduction')->assertNotFound();
});

test('the plugins of a package are listed under it, not among the packages', function () {
    config(['products.laravel-guardian.plugins' => ['laravel-guardian-account']]);

    $this->get('http://docs.test/')
        ->assertOk()
        ->assertSee('href="http://laravel-guardian.test"', false)
        ->assertSee('href="http://laravel-guardian-account.test"', false)
        ->assertDontSee('composer require datalogix/laravel-guardian-account')
        ->assertDontSee('href="http://laravel-guardian-br.test"', false);
});

test('a plugin answers on its own domain, its parent checked in the switcher', function () {
    config(['products.laravel-guardian-account.docs' => $this->folder]);

    $html = $this->get('http://laravel-guardian-account.test/docs/introduction')->assertOk()->getContent();

    expect($html)->toContain('<title>Introduction · Laravel Guardian Account</title>')
        ->toContain('href="http://laravel-guardian.test"')
        ->not->toContain('href="http://laravel-guardian-br.test"');
});

test('a plugin links to its parent in the top bar, as a page of another site', function (string $url, string $parent) {
    config(['products.laravel-guardian-account.docs' => $this->folder]);

    $html = $this->get($url)->assertOk()->getContent();

    // Not navigated in place nor active, though /laravel-guardian starts /laravel-guardian-account.
    expect($html)->toMatch('#<a\s+href="'.preg_quote($parent, '#').'"\s+class="rounded-md px-3 py-1\.5 transition text-zinc-500[^"]*"\s*>Laravel Guardian</a>#');
})->with([
    'its domain' => ['http://laravel-guardian-account.test/docs/introduction', 'http://laravel-guardian.test'],
    'its path' => ['http://docs.test/laravel-guardian-account/docs/introduction', '/laravel-guardian'],
]);

test('every page can switch package, and go back to the list unless the app\'s address is a product\'s', function () {
    config(['app.url' => 'http://docs.test']);

    $html = $this->get('http://laravel-datatable.test/docs/introduction')->assertOk()->getContent();

    expect($html)->toContain('data-site-packages')
        ->toContain('href="http://tallkit.test"')
        ->toContain('href="http://docs.test"');

    config(['app.url' => 'http://tallkit.test']);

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

test('on a host no package claims, a product answers under its name and keeps its links there', function () {
    $this->get('http://docs.test/laravel-datatable')->assertOk()->assertSee('href="/laravel-datatable/docs/column-types"', false);
    $this->get('http://docs.test/laravel-datatable/docs')->assertRedirect('/laravel-datatable/docs/introduction');
    $this->get('http://docs.test/laravel-datatable/docs/missing')->assertNotFound();

    $html = $this->get('http://docs.test/laravel-datatable/docs/introduction')->assertOk()->getContent();

    expect($html)->toContain('<title>Introduction · Laravel Datatable</title>')
        ->toContain('href="/laravel-datatable/docs/installation#package"')
        ->toContain('href="http://tallkit.test"')
        ->toMatch('#rel="canonical"\s+href="https://laravel-datatable\.datalogix\.com\.br/docs/introduction"#')
        ->not->toContain('href="/docs/');
});

test('the same page read on both addresses has the links of each', function () {
    foreach (['http://laravel-datatable.test' => '', 'http://docs.test/laravel-datatable' => '/laravel-datatable', 'https://laravel-datatable.datalogix.com.br' => ''] as $address => $base) {
        expect($this->get($address.'/docs/introduction')->assertOk()->getContent())
            ->toContain('href="'.$base.'/docs/installation#package"')
            ->toContain('href="'.$base.'/docs/installation"');
    }
});

test('the other names of a product go to its path, and its path on a package domain to its domain', function (string $url, string $target) {
    $this->get($url)->assertStatus(301)->assertRedirect($target);
})->with([
    ['http://docs.test/datatable', 'http://docs.test/laravel-datatable'],
    ['http://docs.test/datatable/docs/installation?a=1', 'http://docs.test/laravel-datatable/docs/installation?a=1'],
    ['http://tallkit.test/tallkit/docs/installation?a=1', 'http://tallkit.test/docs/installation?a=1'],
    ['http://tallkit.test/laravel-datatable', 'http://laravel-datatable.test'],
]);

test('on a host no package claims, a page goes back to the list at its root', function () {
    config(['app.url' => 'http://other.test']);

    expect($this->get('http://docs.test/laravel-datatable/docs/introduction')->assertOk()->getContent())
        ->toContain('All packages')
        ->toContain('href="/"')
        ->not->toContain('href="http://other.test"');
});
