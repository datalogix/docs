<?php

namespace App\Packages\Tallkit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * TALLKit's part of the site: the `<x-showcase.*>` components its component pages are built with (one
 * page per doc, packages/tallkit/component) and the Livewire components of its live examples.
 * Its pages are routes/packages/tallkit.php; what its examples fetch, tallkit-examples.php.
 */
class TallkitServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/packages/tallkit/components'));
        LiveExamples::registerAll();

        Route::middleware('web')->group(base_path('routes/packages/tallkit-examples.php'));
    }
}
