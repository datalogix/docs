<?php

use App\Packages\LaravelDatatable\LiveExamples;

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
|
| Every Datalogix package documented by this app, each on its own domains: the package's name under
| datalogix.com.br. Their guides are the package's docs/ (docs/README.md is the menu), served by
| routes/docs.php unless the package names its own `routes` (with `home`: a home page of its own
| rather than a redirect to its first guide). TALLKit adds its showcase (`showcase`: a
| page per component with live examples, in its `routes`) and reads its docs through
| `php artisan tallkit:docs`; the others are read from `docs`, which `php artisan docs:pull` fills, or
| a local clone (../laravel-datatable/docs). A host no product claims shows the page listing them all,
| where the package's `paths` (the ones it had under the shared docs domain) redirect to its domain.
|
| A product's `domains` are every host it answers on, the first being its public one; links between
| products keep to the same kind of host (a `.test` page links to `.test` ones). Add `<package>.test`
| for Laravel Herd (`herd link <package>` in this folder).
|
*/

$domains = fn (string $package, string ...$more) => array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env(strtoupper(str_replace('-', '_', $package)).'_DOMAINS', implode(',', [$package.'.datalogix.com.br', $package.'.test', ...$more]))),
)));

return [

    'tallkit' => [
        'name' => 'TALLKit',
        'description' => 'Blade components for the TALL stack: Tailwind CSS, Alpine.js, Laravel and Livewire.',
        'repository' => 'datalogix/tallkit',
        // The address it had before, and the folder's own Herd host (the visual test uses it).
        'domains' => $domains('tallkit', 'tallkit.on-forge.com', 'tallkit-site.test'),
        'showcase' => true,
        'routes' => 'routes/packages/tallkit.php',
        'paths' => ['tallkit'],
    ],

    'laravel-datatable' => [
        'name' => 'Laravel Datatable',
        'description' => 'Server-driven data tables for Laravel and Livewire.',
        'icon' => 'mdi:table-large',
        'repository' => 'datalogix/laravel-datatable',
        'ref' => env('LARAVEL_DATATABLE_DOCS_REF', 'main'),
        'docs' => env('LARAVEL_DATATABLE_DOCS_PATH', 'storage/app/docs/laravel-datatable'),
        // Runs the ```php live blocks of its docs once the package is installed here (code only until then).
        'live' => LiveExamples::class,
        'domains' => $domains('laravel-datatable'),
        // Its home (a live table) besides the guides of routes/docs.php.
        'routes' => 'routes/packages/laravel-datatable.php',
        'home' => true,
        'paths' => ['datatable', 'laravel-datatable'],
    ],

];
