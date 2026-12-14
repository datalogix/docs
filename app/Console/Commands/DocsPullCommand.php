<?php

namespace App\Console\Commands;

use App\Support\DocFiles;
use App\Support\Products;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Downloads the docs/ of every product (config/products.php) from GitHub, at its `ref` (main by
 * default), into its `docs` folder, where the site reads them. A file at a time, so a docs/ the
 * package's archive leaves out is still found, and only those that changed since the last time.
 *
 * When the docs describe code the site runs (Site::code()), a doc comes from the ref only where its code
 * is the installed release's. The doc of a changed one stays as released,
 * and one the release does not have stays out, until the next release.
 *
 * Composer runs it with --soft after install and update, so each deploy takes the docs as they are:
 * a failure then only warns, and the product keeps the docs it had.
 */
class DocsPullCommand extends Command
{
    protected $signature = 'docs:pull
        {product? : Only this product (its key in config/products.php)}
        {--ref= : Another branch or tag, instead of the one in config/products.php}
        {--soft : Warn instead of failing when the docs cannot be updated}';

    protected $description = 'Download the docs of every product from GitHub';

    protected const TREE = 'https://api.github.com/repos/%s/git/trees/%s?recursive=1';

    protected const RAW = 'https://raw.githubusercontent.com/%s/%s/%s';

    public function handle(): int
    {
        $only = $this->argument('product');

        if ($only !== null && Products::get($only) === null) {
            $this->error("No product [{$only}] in config/products.php.");

            return self::FAILURE;
        }

        $failed = false;

        foreach (Products::all() as $key => $product) {
            if ($only !== null && $only !== $key) {
                continue;
            }

            $failed = ! $this->pull($key, $product) || $failed;
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $product
     */
    protected function pull(string $key, array $product): bool
    {
        $folder = (string) ($product['docs'] ?? 'storage/app/docs/'.$key);

        if ($folder === '') {
            return $this->failWith("[{$key}] Its docs folder is empty in config/products.php.");
        }

        $target = str_starts_with($folder, '/') ? $folder : base_path($folder);
        $repository = $this->repositoryOf($target);

        // A local clone (LARAVEL_DATATABLE_DOCS_PATH=../laravel-datatable/docs) is never overwritten.
        if ($repository !== null && $repository !== realpath(base_path())) {
            return $this->failWith("[{$key}] {$target} is in the git repository {$repository}: the docs are read from there, not downloaded.");
        }

        $ref = (string) ($this->option('ref') ?: $product['ref'] ?? 'main');
        $work = storage_path('framework/docs-'.$key.'-'.Str::random(8));

        try {
            // The files of the ref, rather than its archive: a package's .gitattributes may leave docs/
            // out of it (export-ignore), as it should for Composer's download.
            $tree = $this->github()->get(sprintf(self::TREE, $product['repository'], rawurlencode($ref)));

            if ($tree->failed()) {
                return $this->failWith("[{$key}] GitHub answered {$tree->status()} for {$product['repository']} [{$ref}].");
            }

            // Every file of the ref, with the hash Git gives its contents.
            $hashes = collect($tree->json('tree', []))
                ->where('type', 'blob')
                ->mapWithKeys(fn (array $item) => [$item['path'] => $item['sha'] ?? '']);

            // The docs, at the root of docs/ and one subfolder down (DocFiles), each copied to the same place.
            $files = $hashes->keys()->filter(fn (string $path) => preg_match('#^docs/([^/]+/)?[^/]+\.md$#', $path) === 1)->values();

            if ($files->isEmpty()) {
                return $this->failWith("[{$key}] No docs found in {$product['repository']} [{$ref}].");
            }

            $release = base_path('vendor/'.$product['repository']);
            $released = collect();

            if ($code = Products::site($key)->code()) {
                $released = $this->released($release, $files, $hashes, $code);
                $files = $this->runnable($release, $files)->reject(fn (string $path) => $released->has(basename($path, '.md')))->values();
            }

            File::ensureDirectoryExists($work.'/docs');

            foreach ($files as $path) {
                File::ensureDirectoryExists(dirname($copy = $work.'/'.$path));

                // The same file as the one already here needs no download.
                $current = $target.Str::after($path, 'docs');

                if (File::isFile($current) && $this->hash($current) === $hashes[$path]) {
                    File::copy($current, $copy);

                    continue;
                }

                $file = $this->github()->get(sprintf(self::RAW, $product['repository'], $ref, $path));

                if ($file->failed()) {
                    return $this->failWith("[{$key}] GitHub answered {$file->status()} for {$path} of {$product['repository']} [{$ref}].");
                }

                File::put($copy, $file->body());
            }

            foreach ($released as $path) {
                File::ensureDirectoryExists(dirname($copy = $work.'/docs/'.DocFiles::relative($release.'/docs', $path)));
                File::copy($path, $copy);
            }

            // Swapped in place of the old folder at the end, so a page never reads half of them.
            File::deleteDirectory($target.'.old');

            if (File::isDirectory($target)) {
                File::moveDirectory($target, $target.'.old');
            }

            File::ensureDirectoryExists(dirname($target));
            File::moveDirectory($work.'/docs', $target);
            File::deleteDirectory($target.'.old');
        } catch (Throwable $e) {
            return $this->failWith("[{$key}] Could not update the docs: ".$e->getMessage());
        } finally {
            File::deleteDirectory($work);
        }

        $this->info('['.$key.'] '.$files->count()." docs from {$product['repository']} [{$ref}]".($released->isEmpty() ? '.' : ", {$released->count()} from the installed release."));

        return true;
    }

    /**
     * The ref's docs the installed release has too, and the index.
     *
     * @param  Collection<int, string>  $files
     * @return Collection<int, string>
     */
    protected function runnable(string $release, Collection $files): Collection
    {
        $installed = DocFiles::all($release.'/docs');

        return $files->filter(fn (string $path) => $path === 'docs/README.md' || isset($installed[basename($path, '.md')]));
    }

    /**
     * The installed release's docs to keep, by slug: those the ref does not have, or whose code it changed.
     *
     * @param  Collection<int, string>  $files
     * @param  Collection<string, string>  $hashes
     * @param  array<int, string>  $code  Where the code of a doc is in the repository, `{slug}` being the doc's
     * @return Collection<string, string>
     */
    protected function released(string $release, Collection $files, Collection $hashes, array $code): Collection
    {
        $slugs = $files->reject(fn (string $path) => $path === 'docs/README.md')->map(fn (string $path) => basename($path, '.md'));

        return collect(DocFiles::all($release.'/docs'))
            ->reject(function (string $path, string $slug) use ($release, $slugs, $hashes, $code) {
                $paths = str_replace('{slug}', $slug, $code);

                return $slugs->contains($slug) && $this->code($release, $paths) === $hashes
                    ->filter(fn (string $hash, string $file) => Str::startsWith($file, array_map(fn (string $path) => $path.'/', $paths)) || in_array($file, $paths, true))
                    ->sortKeys()
                    ->all();
            })
            ->when(! $files->contains('docs/README.md') && File::exists($release.'/docs/README.md'), fn (Collection $docs) => $docs->put('README', $release.'/docs/README.md'));
    }

    /**
     * The hash of each installed file in these paths (folders or files), by its path in the repository.
     *
     * @param  array<int, string>  $paths
     * @return array<string, string>
     */
    protected function code(string $release, array $paths): array
    {
        return collect($paths)
            ->map(fn (string $path) => $release.'/'.$path)
            ->flatMap(fn (string $path) => File::isDirectory($path) ? array_map(fn ($file) => $file->getPathname(), File::allFiles($path, true)) : array_filter([$path], File::isFile(...)))
            ->mapWithKeys(fn (string $path) => [Str::after($path, $release.'/') => $this->hash($path)])
            ->sortKeys()
            ->all();
    }

    /**
     * The hash Git gives the contents of a file.
     */
    protected function hash(string $path): string
    {
        $contents = File::get($path);

        return sha1('blob '.strlen($contents)."\0".$contents);
    }

    protected function github(): PendingRequest
    {
        return Http::timeout(60)
            // A dropped connection or a GitHub error is tried again; a missing ref or file is not.
            ->retry(2, 500, fn (Throwable $e) => $e instanceof ConnectionException || ($e instanceof RequestException && $e->response->serverError()), throw: false)
            ->when(config('services.github.token'), fn (PendingRequest $http, string $token) => $http->withToken($token));
    }

    /**
     * The root of the git repository holding the path (from its nearest existing folder), if any.
     */
    protected function repositoryOf(string $path): ?string
    {
        while (! is_dir($path) && dirname($path) !== $path) {
            $path = dirname($path);
        }

        for ($folder = realpath($path); $folder; $folder = dirname($folder) === $folder ? false : dirname($folder)) {
            if (file_exists($folder.'/.git')) {
                return $folder;
            }
        }

        return null;
    }

    protected function failWith(string $message): bool
    {
        if ($this->option('soft')) {
            $this->warn($message.' The site keeps the docs it has.');

            return true;
        }

        $this->error($message);

        return false;
    }
}
