<?php

use App\Support\LiveExamples;
use App\Support\Site;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
|
| Every Datalogix package documented by this app, each on its own domains, by its name, and under
| /<package> on any host no package claims (datalogix.com.br/tallkit). A package that
| only has guides needs the first group of options; the others are for what goes beyond them.
|
| Every package:
|
| - name         Its brand on the site
| - description  One sentence, on the page that lists every package and in the meta description
| - repository   Its GitHub repository, whose docs/ folder is the source (docs/README.md is the menu)
|
| Optional:
|
| - icon         Its icon (a box by default)
| - ref          The branch or tag its docs come from (main by default)
| - paths        Other names for its path on those hosts, redirected to /<package>
|
| Found by the package's name, set here only to replace it:
|
| - domains      Every host it answers on, the public one first: <package>.datalogix.com.br,
|                <package>.localhost (`composer dev`) and <package>.test (Laravel Herd: `herd link
|                <package>`). A list set here replaces all of them
| - docs         The folder its docs are read from, storage/app/docs/<package>, which `php artisan docs:pull`
|                fills; <PACKAGE>_DOCS_PATH in .env reads a local clone instead (../<package>/docs)
| - routes       routes/packages/<package>.php, when it exists: its own pages, with its home at `/`. Without
|                it, routes/docs.php: its guides, `/` going to the first one
| - live         App\Packages\<Package>\LiveExamples, when it exists (an App\Support\LiveExamples): it runs
|                the ```php live blocks of its docs. Without it they show as code only
| - site         App\Packages\<Package>\Site, when it exists (an App\Support\Site): what its site does in a
|                way of its own (menu, logo, links, pages). Without it, its guides
|
*/

$found = function (string $package) {
    $routes = 'routes/packages/'.$package.'.php';
    $namespace = 'App\\Packages\\'.Str::studly($package);

    return [
        'domains' => [$package.'.datalogix.com.br', $package.'.localhost', $package.'.test'],
        'docs' => env(strtoupper(str_replace('-', '_', $package)).'_DOCS_PATH', 'storage/app/docs/'.$package),
        'routes' => is_file(base_path($routes)) ? $routes : null,
        'live' => is_a($namespace.'\\LiveExamples', LiveExamples::class, true) ? $namespace.'\\LiveExamples' : null,
        'site' => is_a($namespace.'\\Site', Site::class, true) ? $namespace.'\\Site' : Site::class,
    ];
};

$products = [

    'tallkit' => [
        'name' => 'TALLKit',
        'description' => 'Blade components for the TALL stack: Tailwind CSS, Alpine.js, Laravel and Livewire.',
        'repository' => 'datalogix/tallkit',
    ],

    'laravel-datatable' => [
        'name' => 'Laravel Datatable',
        'description' => 'Server-driven data tables for Laravel and Livewire.',
        'repository' => 'datalogix/laravel-datatable',

        'icon' => 'mdi:table-large',
        'paths' => ['datatable'],
    ],

];

return collect($products)->map(fn (array $product, string $package) => [...$found($package), ...$product])->all();
