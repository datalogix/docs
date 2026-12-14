<?php

use App\Packages\LaravelDatatable\LaravelDatatableServiceProvider;
use App\Packages\Tallkit\TallkitServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    TallkitServiceProvider::class,
    LaravelDatatableServiceProvider::class,
];
