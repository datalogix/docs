<?php

namespace App\Packages\LaravelDatatable;

use App\Packages\LaravelDatatable\Console\ResetPostsCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

/**
 * Laravel Datatable's part of the site: the sample posts its live examples list (their table, and an
 * hourly reset, since the examples change them) and the examples written so far, registered as
 * Livewire components (LiveExamples). Its guides need nothing here: they are its docs/.
 */
class LaravelDatatableServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        LiveExamples::registerAll();

        if ($this->app->runningInConsole()) {
            $this->commands([ResetPostsCommand::class]);
        }

        $this->callAfterResolving(Schedule::class, fn (Schedule $schedule) => $schedule->command(ResetPostsCommand::class)->hourly());
    }
}
