<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // An icon missing from storage/app/tallkit/icons (always, on a fresh CI runner) would be fetched from
        // api.iconify.design, a stray request in the tests: it renders as no icon instead.
        config(['tallkit.icon.fetch' => false]);
    }
}
