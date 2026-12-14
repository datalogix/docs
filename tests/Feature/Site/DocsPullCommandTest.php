<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/pulled-docs');
    File::deleteDirectory($this->folder);
    config(['products.laravel-datatable.docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

/**
 * GitHub answering for a repository with these files: the tree of its ref and each file's contents.
 *
 * @param  array<string, string>  $files
 * @return array<string, mixed>
 */
function githubRepository(array $files, string $ref = 'main'): array
{
    $tree = collect($files)->keys()->map(fn (string $path) => ['path' => $path, 'type' => 'blob'])
        ->push(['path' => 'docs', 'type' => 'tree'])
        ->values()
        ->all();

    return [
        "api.github.com/repos/datalogix/laravel-datatable/git/trees/{$ref}*" => Http::response(['tree' => $tree]),
        ...collect($files)->mapWithKeys(fn (string $contents, string $path) => [
            "raw.githubusercontent.com/datalogix/laravel-datatable/{$ref}/{$path}" => Http::response($contents),
        ])->all(),
    ];
}

test('it replaces the docs of a product with those of its ref', function () {
    Http::fake(githubRepository([
        'docs/README.md' => "# Documentation\n",
        'docs/tables.md' => "# Tables\n",
        'docs/images/table.png' => 'png',
        'README.md' => "# Not a doc\n",
        'src/DataTable.php' => '<?php',
    ]));

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/removed.md', '# Removed');

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('[laravel-datatable] 2 docs from datalogix/laravel-datatable [main].')
        ->assertSuccessful();

    expect(collect(File::files($this->folder))->map->getFilename()->sort()->values()->all())->toBe(['README.md', 'tables.md'])
        ->and(File::get($this->folder.'/tables.md'))->toBe("# Tables\n");
});

test('the docs keep their subfolders, one level down', function () {
    Http::fake(githubRepository([
        'docs/README.md' => "# Documentation\n",
        'docs/columns/column-types.md' => "# Column types\n",
        'docs/columns/deep/too-deep.md' => "# Too deep\n",
    ]));

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])->assertSuccessful();

    expect(File::get($this->folder.'/columns/column-types.md'))->toBe("# Column types\n")
        ->and(File::exists($this->folder.'/columns/deep/too-deep.md'))->toBeFalse();
});

test('it reads another ref', function () {
    config(['products.laravel-datatable.ref' => 'v1.0.0']);
    Http::fake(githubRepository(['docs/tables.md' => "# Tables v1\n"], 'v1.0.0'));

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('[laravel-datatable] 1 docs from datalogix/laravel-datatable [v1.0.0].')
        ->assertSuccessful();

    expect(File::get($this->folder.'/tables.md'))->toBe("# Tables v1\n");
});

test('it sends the GitHub token when there is one', function () {
    config(['services.github.token' => 'secret']);
    Http::fake(githubRepository(['docs/tables.md' => "# Tables\n"]));

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])->assertSuccessful();

    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer secret'));
});

test('a failed download fails and keeps the docs, or only warns with --soft', function (array $options, int $code, string $output) {
    Http::fake(['*' => Http::response('', 404)]);
    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/tables.md', '# Kept');

    $this->artisan('docs:pull', ['product' => 'laravel-datatable', ...$options])
        ->expectsOutputToContain($output)
        ->assertExitCode($code);

    expect(File::get($this->folder.'/tables.md'))->toBe('# Kept');
})->with([
    'strict' => [[], 1, 'GitHub answered 404 for datalogix/laravel-datatable [main].'],
    'soft' => [['--soft' => true], 0, 'The site keeps the docs it has.'],
]);

test('a repository without docs fails', function () {
    Http::fake(githubRepository(['README.md' => "# Readme\n"]));

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('No docs found in datalogix/laravel-datatable [main].')
        ->assertFailed();
});

test('a doc that cannot be downloaded fails and keeps the docs', function () {
    Http::fake([
        'api.github.com/*' => Http::response(['tree' => [['path' => 'docs/tables.md', 'type' => 'blob']]]),
        'raw.githubusercontent.com/*' => Http::response('', 404),
    ]);
    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/tables.md', '# Kept');

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('GitHub answered 404 for docs/tables.md of datalogix/laravel-datatable [main].')
        ->assertFailed();

    expect(File::get($this->folder.'/tables.md'))->toBe('# Kept');
});

test('it never writes into another git repository', function () {
    $clone = storage_path('framework/testing/clone');
    File::ensureDirectoryExists($clone.'/.git');
    File::ensureDirectoryExists($clone.'/docs');
    config(['products.laravel-datatable.docs' => $clone.'/docs']);
    Http::fake();

    try {
        $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
            ->expectsOutputToContain('the docs are read from there, not downloaded')
            ->assertFailed();

        Http::assertNothingSent();
    } finally {
        File::deleteDirectory($clone);
    }
});

test('an unknown product fails', function () {
    $this->artisan('docs:pull', ['product' => 'nothing'])
        ->expectsOutputToContain('No product [nothing] in config/products.php.')
        ->assertFailed();
});

test('without a product it pulls TALLKit\'s docs too', function () {
    config(['products.tallkit.docs' => storage_path('framework/testing/pulled-tallkit')]);
    Http::fake(['*' => Http::response('', 500)]);

    try {
        $this->artisan('docs:pull', ['--soft' => true])
            ->expectsOutputToContain('GitHub answered 500 for datalogix/tallkit [main].')
            ->expectsOutputToContain('GitHub answered 500 for datalogix/laravel-datatable [main].')
            ->assertSuccessful();
    } finally {
        File::deleteDirectory(storage_path('framework/testing/pulled-tallkit'));
    }
});
