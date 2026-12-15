<?php

namespace App\Packages\LaravelDatatable;

use App\Support\Site as BaseSite;

/**
 * Laravel Datatable's site: its guides, with a home of its own (routes/packages/laravel-datatable.php).
 */
class Site extends BaseSite
{
    /**
     * Its examples list the sample posts, which visitors change: a kept page would show them as they were.
     */
    public function cachesPages(): bool
    {
        return false;
    }
}
