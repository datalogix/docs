<?php

use App\Support\DocFiles;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/tallkit-docs');
    File::deleteDirectory($this->folder);
    config(['app.tallkit_docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

/**
 * A .tar.gz as GitHub serves a repository: one folder (tallkit-<ref>/) with these files.
 *
 * @param  array<string, string>  $files
 */
function githubArchive(array $files): string
{
    $tar = storage_path('framework/testing/archive-'.uniqid().'.tar');
    File::ensureDirectoryExists(dirname($tar));

    $archive = new PharData($tar);

    foreach ($files as $path => $contents) {
        $archive->addFromString('tallkit-main/'.$path, $contents);
    }

    $archive->compress(Phar::GZ);
    $body = File::get($tar.'.gz');
    File::delete([$tar, $tar.'.gz']);

    return $body;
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

    Http::fake(['codeload.github.com/datalogix/tallkit/tar.gz/main' => Http::response(githubArchive([
        'docs/button.md' => "# Button fixed\n",
        'docs/card.md' => "# Card with a new prop\n",
        'docs/php.md' => "# PHP fixed\n",
        'docs/unreleased.md' => "# Unreleased\n",
        ...installedCode('button'),
        ...$card,
    ]))]);

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/removed.md', '# Removed');

    $installed = DocFiles::all(base_path('vendor/datalogix/tallkit/docs'));

    $this->artisan('tallkit:docs')
        ->expectsOutputToContain(count($installed).' docs in '.$this->folder.': 2 from [main]')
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
    Http::fake(['codeload.github.com/datalogix/tallkit/tar.gz/docs/site-usage-examples' => Http::response(githubArchive(['docs/tab.md' => "# Tab\n"]))]);

    $this->artisan('tallkit:docs', ['--ref' => 'docs/site-usage-examples'])->assertSuccessful();

    expect(DocFiles::find($this->folder, 'tab'))->not->toBeNull();
});

test('a ref GitHub does not have keeps the docs already there', function () {
    Http::fake(['codeload.github.com/*' => Http::response('Not Found', 404)]);

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/button.md', '# Button');

    $this->artisan('tallkit:docs', ['--ref' => 'missing'])
        ->expectsOutputToContain('GitHub answered 404 for the ref [missing]')
        ->assertFailed();

    expect(File::get($this->folder.'/button.md'))->toBe('# Button');
});

test('an archive without docs keeps the docs already there', function () {
    Http::fake(['codeload.github.com/*' => Http::response(githubArchive(['src/TALLKit.php' => '<?php']))]);

    File::ensureDirectoryExists($this->folder);
    File::put($this->folder.'/button.md', '# Button');

    $this->artisan('tallkit:docs')
        ->expectsOutputToContain('No docs found in the ref [main]')
        ->assertFailed();

    expect(File::get($this->folder.'/button.md'))->toBe('# Button');
});

test('it fails without a docs folder set', function () {
    Http::fake();
    config(['app.tallkit_docs' => '']);

    $this->artisan('tallkit:docs')
        ->expectsOutputToContain('TALLKIT_DOCS_PATH is empty')
        ->assertFailed();

    Http::assertNothingSent();
});

test('with --soft a failure only warns, for composer install and update', function () {
    Http::fake(['codeload.github.com/*' => Http::response('Service Unavailable', 503)]);

    $this->artisan('tallkit:docs', ['--soft' => true])
        ->expectsOutputToContain('GitHub answered 503 for the ref [main]. The site keeps the docs it has.')
        ->assertSuccessful();
});

test('it never writes into another git repository, such as a TALLKit clone', function () {
    $clone = storage_path('framework/testing/tallkit-clone');
    File::ensureDirectoryExists($clone.'/.git');
    File::ensureDirectoryExists($clone.'/docs');
    File::put($clone.'/docs/button.md', '# My unreleased change');
    config(['app.tallkit_docs' => $clone.'/docs']);
    Http::fake();

    try {
        $this->artisan('tallkit:docs')
            ->expectsOutputToContain('is in the git repository')
            ->assertFailed();

        Http::assertNothingSent();
        expect(File::get($clone.'/docs/button.md'))->toBe('# My unreleased change');
    } finally {
        File::deleteDirectory($clone);
    }
});
