<?php

namespace App\Packages\LaravelDatatable\Console;

use App\Packages\LaravelDatatable\PostSeeder;
use Illuminate\Console\Command;

class ResetPostsCommand extends Command
{
    protected $signature = 'laravel-datatable:reset-posts';

    protected $description = 'Put back the sample posts of the Laravel Datatable live examples';

    public function handle(): int
    {
        $this->callSilent('db:seed', ['--class' => PostSeeder::class, '--force' => true]);
        $this->info(PostSeeder::COUNT.' sample posts.');

        return self::SUCCESS;
    }
}
