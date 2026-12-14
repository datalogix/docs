<?php

use App\Support\ProductDocs;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/tallkit-guides');
    File::deleteDirectory($this->folder);
    File::ensureDirectoryExists($this->folder);
    config(['products.tallkit.docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

// A TALLKit guide (recipes.md...), as a component page: its Blade with the ```php live block under it.
const GUIDE_EXAMPLE = <<<'MD'
    # Recipes

    Whole screens.

    ## Counter

    ```blade
    <tk:button wire:click="increment">Clicked {{ $count }} times</tk:button>
    ```

    ```php live
    public int $count = 3;

    public function increment(): void
    {
        $this->count++;
    }
    ```

    ## Code only

    ```blade
    <tk:badge>Shown as code</tk:badge>
    ```
    MD;

test('a Blade block with a php live block under it runs in a TALLKit guide, as on a component page', function () {
    File::put($this->folder.'/README.md', "# Documentation\n\n## Getting started\n\n- [Recipes](recipes.md): whole screens\n");
    File::put($this->folder.'/recipes.md', GUIDE_EXAMPLE);

    $guide = ProductDocs::guide('tallkit', 'recipes');

    expect($guide['live'])->toHaveCount(1)
        ->and(array_values($guide['views']))->toBe(["<tk:button wire:click=\"increment\">Clicked {{ \$count }} times</tk:button>\n"]);

    $html = $this->get('http://tallkit.test/docs/recipes')->assertOk()->getContent();

    expect($html)->toContain('data-live-example')
        ->toContain('Clicked 3 times')
        ->toContain('public int $count = 3;')
        ->toContain('Shown as code')
        ->and(substr_count($html, 'data-live-example'))->toBe(1);
});
