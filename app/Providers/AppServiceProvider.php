<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // The upload examples of the docs take real files from visitors: small ones only. They stay in
        // Livewire's temporary folder (cleaned by Livewire after a day); no example stores them.
        config([
            'livewire.temporary_file_upload.rules' => ['required', 'file', 'max:1024'],
            'tallkit.upload.max_size' => 1024,
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The docs site is in English, whatever APP_LOCALE says, so labels and messages match the docs.
        app()->setLocale('en');
    }
}
