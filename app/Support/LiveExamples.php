<?php

namespace App\Support;

/**
 * Runs the live examples of a package's docs: the ```php live blocks of its guides. A package's is
 * App\Packages\<Package>\LiveExamples, found by its name; without it its blocks show as code only.
 */
interface LiveExamples
{
    /**
     * The name of the Livewire component that runs this code, or null to show it as code only
     * (the package is not installed on the site yet).
     */
    public function component(string $code): ?string;

    /**
     * The code shown for the block when it runs: the whole Livewire component (ExampleCode), as an
     * app would write it.
     */
    public function code(string $code): string;
}
