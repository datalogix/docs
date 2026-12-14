<?php

use App\Support\DocFiles;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/tallkit-docs');
    File::deleteDirectory($this->folder);
    config(['products.tallkit.docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

/**
 * GitHub answering for TALLKit's repository with these files at a ref.
 *
 * @param  array<string, string>  $files
 * @return array<string, mixed>
 */
function tallkitRepository(array $files, string $ref = 'main'): array
{
    $tree = collect($files)->map(fn (string $contents, string $path) => [
        'path' => $path,
        'type' => 'blob',
        'sha' => sha1('blob '.strlen($contents)."\0".$contents),
    ])->values()->all();

    return [
        'api.github.com/repos/datalogix/tallkit/git/trees/'.rawurlencode($ref).'*' => Http::response(['tree' => $tree]),
        ...collect($files)->mapWithKeys(fn (string $contents, string $path) => [
            "raw.githubusercontent.com/datalogix/tallkit/{$ref}/{$path}" => Http::response($contents),
        ])->all(),
    ];
}

/**
 * The code of an installed component (its views and script), by path in the repository.
 *
 * @return array<string, string>
 */
function installedCode(string $slug): array
{
    $root = base_path('vendor/datalogix/tallkit');
    $script = $root.'/resources/js/components/'.$slug.'.js';

    return collect(File::allFiles($root.'/resources/views/'.$slug))
        ->map->getPathname()
        ->when(File::isFile($script), fn ($paths) => $paths->push($script))
        ->mapWithKeys(fn (string $path) => [ltrim(Str::after($path, $root), '/') => File::get($path)])
        ->all();
}

test('it takes the doc of the ref only where the component code is the installed release\'s', function () {
    $card = installedCode('card');
    $card[array_key_first($card)] .= "\n{{-- changed --}}";

    Http::fake(tallkitRepository([
        'docs/button.md' => "# Button fixed\n",
        'docs/card.md' => "# Card with a new prop\n",
        'docs/php.md' => "# PHP fixed\n",
        'docs/unreleased.md' => "# Unreleased\n",
        ...installedCode('button'),
        ...$card,
    ]));

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/removed.md', '# Removed');

    $installed = DocFiles::all(base_path('vendor/datalogix/tallkit/docs'));

    $this->artisan('docs:pull', ['product' => 'tallkit'])
        ->expectsOutputToContain('[tallkit] 2 docs from datalogix/tallkit [main]')
        ->assertSuccessful();

    // Each doc keeps its place in the folder it comes from: the ref's at its root, the release's in a subfolder.
    expect(array_keys(DocFiles::all($this->folder)))->toEqualCanonicalizing(array_keys($installed))
        ->and(File::get($this->folder.'/button.md'))->toBe("# Button fixed\n")
        ->and(File::get($this->folder.'/php.md'))->toBe("# PHP fixed\n")
        ->and(File::get(DocFiles::find($this->folder, 'card')))->toBe(File::get($installed['card']))
        ->and(DocFiles::relative($this->folder, DocFiles::find($this->folder, 'card')))->toBe(DocFiles::relative(base_path('vendor/datalogix/tallkit/docs'), $installed['card']))
        ->and(File::exists($this->folder.'/README.md'))->toBeTrue()
        ->and(DocFiles::find($this->folder, 'unreleased'))->toBeNull()
        ->and(File::exists($this->folder.'/removed.md'))->toBeFalse()
        ->and(File::isDirectory($this->folder.'.old'))->toBeFalse();
});

test('it downloads another branch or tag with --ref', function () {
    Http::fake(tallkitRepository(['docs/php.md' => "# PHP of the branch\n"], 'docs/site-usage-examples'));

    $this->artisan('docs:pull', ['product' => 'tallkit', '--ref' => 'docs/site-usage-examples'])->assertSuccessful();

    expect(File::get(DocFiles::find($this->folder, 'php')))->toBe("# PHP of the branch\n");
});

test('a doc that did not change is not downloaded again', function () {
    Http::fake(tallkitRepository(['docs/php.md' => "# PHP\n"]));

    $this->artisan('docs:pull', ['product' => 'tallkit'])->assertSuccessful();
    Http::assertSentCount(2);

    $this->artisan('docs:pull', ['product' => 'tallkit'])->assertSuccessful();
    Http::assertSentCount(3);

    expect(File::get($this->folder.'/php.md'))->toBe("# PHP\n");
});

test('it fails without a docs folder set', function () {
    Http::fake();
    config(['products.tallkit.docs' => '']);

    $this->artisan('docs:pull', ['product' => 'tallkit'])
        ->expectsOutputToContain('[tallkit] Its docs folder is empty')
        ->assertFailed();

    Http::assertNothingSent();
});
