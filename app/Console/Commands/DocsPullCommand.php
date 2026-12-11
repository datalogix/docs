<?php

namespace App\Console\Commands;

use App\Support\DocFiles;
use App\Support\ProductDocs;
use App\Support\Products;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PharData;
use Throwable;

/**
 * Downloads the docs/ of each documented product (config/products.php) from GitHub, at its `ref`
 * (main by default), into the folder the site reads, and TALLKit's through `tallkit:docs`.
 * Composer runs it with --soft after install and update, so each deploy takes the docs as they are:
 * a failure then only warns, and the product keeps the docs it had.
 */
class DocsPullCommand extends Command
{
    protected $signature = 'docs:pull
        {product? : Only this product (its key in config/products.php)}
        {--soft : Warn instead of failing when the docs cannot be updated}';

    protected $description = 'Download the docs of every product from GitHub';

    protected const ARCHIVE = 'https://codeload.github.com/%s/tar.gz/%s';

    public function handle(): int
    {
        $only = $this->argument('product');

        if ($only !== null && Products::get($only) === null) {
            $this->error("No product [{$only}] in config/products.php.");

            return self::FAILURE;
        }

        $failed = false;

        if ($only === null || $only === 'tallkit') {
            $failed = $this->call('tallkit:docs', ['--soft' => $this->option('soft')]) !== self::SUCCESS;
        }

        foreach (Products::documented() as $key => $product) {
            if ($only === null || $only === $key) {
                $failed = ! $this->pull($key, $product) || $failed;
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $product
     */
    protected function pull(string $key, array $product): bool
    {
        $target = ProductDocs::folder($key);
        $repository = $this->repositoryOf($target);

        // A local clone (LARAVEL_DATATABLE_DOCS_PATH=../laravel-datatable/docs) is never overwritten.
        if ($repository !== null && $repository !== realpath(base_path())) {
            return $this->failWith("[{$key}] {$target} is in the git repository {$repository}: the docs are read from there, not downloaded.");
        }

        $ref = (string) ($product['ref'] ?? 'main');
        // A new path each run: PharData keeps the archives it opened, by path, for the whole process.
        $work = storage_path('framework/docs-'.$key.'-'.Str::random(8));

        try {
            File::ensureDirectoryExists($work);

            $response = Http::timeout(60)
                ->when(config('services.github.token'), fn ($http, $token) => $http->withToken($token))
                ->get(sprintf(self::ARCHIVE, $product['repository'], $ref));

            if ($response->failed()) {
                return $this->failWith("[{$key}] GitHub answered {$response->status()} for {$product['repository']} [{$ref}].");
            }

            File::put($work.'/docs.tar.gz', $response->body());

            // The archive holds one folder (<repository>-<ref>/) with the whole repository.
            (new PharData($work.'/docs.tar.gz'))->extractTo($work.'/extracted');
            $docs = File::glob($work.'/extracted/*/docs')[0] ?? null;
            // Its root and one subfolder down (DocFiles), each copied to the same place.
            $files = $docs ? [...File::glob($docs.'/*.md'), ...File::glob($docs.'/*/*.md')] : [];

            if ($files === []) {
                return $this->failWith("[{$key}] No docs found in {$product['repository']} [{$ref}].");
            }

            File::ensureDirectoryExists($work.'/docs');

            foreach ($files as $file) {
                File::ensureDirectoryExists(dirname($copy = $work.'/docs/'.DocFiles::relative($docs, $file)));
                File::copy($file, $copy);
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

        $this->info('['.$key.'] '.count($files)." docs from {$product['repository']} [{$ref}].");

        return true;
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
