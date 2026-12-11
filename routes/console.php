<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every package's docs, in case a GitHub webhook call (/webhooks/github) was missed or is not set up.
Schedule::command('docs:pull --soft')->hourly()->withoutOverlapping();
