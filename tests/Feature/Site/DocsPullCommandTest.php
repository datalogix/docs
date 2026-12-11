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
 * A .tar.gz as GitHub serves a repository: one folder with these files.
 *
 * @param  array<string, string>  $files
 */
function repositoryArchive(array $files): string
{
    $tar = storage_path('framework/testing/repository-'.uniqid().'.tar');
    File::ensureDirectoryExists(dirname($tar));

    $archive = new PharData($tar);

    foreach ($files as $path => $contents) {
        $archive->addFromString('laravel-datatable-main/'.$path, $contents);
    }

    $archive->compress(Phar::GZ);
    $body = File::get($tar.'.gz');
    File::delete([$tar, $tar.'.gz']);

    return $body;
}

test('it replaces the docs of a product with those of its ref', function () {
    Http::fake(['codeload.github.com/datalogix/laravel-datatable/tar.gz/main' => Http::response(repositoryArchive([
        'docs/README.md' => "# Documentation\n",
        'docs/tables.md' => "# Tables\n",
        'README.md' => "# Not a doc\n",
        'src/DataTable.php' => '<?php',
    ]))]);

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/removed.md', '# Removed');

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('[laravel-datatable] 2 docs from datalogix/laravel-datatable [main].')
        ->assertSuccessful();

    expect(collect(File::files($this->folder))->map->getFilename()->sort()->values()->all())->toBe(['README.md', 'tables.md'])
        ->and(File::get($this->folder.'/tables.md'))->toBe("# Tables\n");
});

test('the docs keep their subfolders', function () {
    Http::fake(['codeload.github.com/datalogix/laravel-datatable/tar.gz/main' => Http::response(repositoryArchive([
        'docs/README.md' => "# Documentation\n",
        'docs/columns/column-types.md' => "# Column types\n",
    ]))]);

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])->assertSuccessful();

    expect(File::get($this->folder.'/columns/column-types.md'))->toBe("# Column types\n");
});

test('it sends the GitHub token when there is one', function () {
    config(['services.github.token' => 'secret']);
    Http::fake(['*' => Http::response(repositoryArchive(['docs/tables.md' => "# Tables\n"]))]);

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
    Http::fake(['*' => Http::response(repositoryArchive(['README.md' => "# Readme\n"]))]);

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('No docs found in datalogix/laravel-datatable [main].')
        ->assertFailed();
});

test('an archive that cannot be read fails', function () {
    Http::fake(['*' => Http::response('not an archive')]);

    $this->artisan('docs:pull', ['product' => 'laravel-datatable'])
        ->expectsOutputToContain('Could not update the docs')
        ->assertFailed();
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
    config(['app.tallkit_docs' => storage_path('framework/testing/pulled-tallkit')]);
    Http::fake(['*' => Http::response('', 500)]);

    try {
        $this->artisan('docs:pull', ['--soft' => true])
            ->expectsOutputToContain('GitHub answered 500 for the ref [main].')
            ->expectsOutputToContain('GitHub answered 500 for datalogix/laravel-datatable [main].')
            ->assertSuccessful();
    } finally {
        File::deleteDirectory(storage_path('framework/testing/pulled-tallkit'));
    }
});
