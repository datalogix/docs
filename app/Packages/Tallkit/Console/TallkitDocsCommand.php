<?php

namespace App\Packages\Tallkit\Console;

use App\Support\DocFiles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PharData;
use Throwable;

/**
 * Downloads the docs of a TALLKit branch from GitHub into the folder the site reads
 * (TALLKIT_DOCS_PATH), so a docs fix goes live on the next deploy without a new release,
 * for the components whose code is the same as the installed release's.
 * Composer runs it with --soft after install and update: a failure then only warns, and the
 * site keeps the docs it had (or the installed release's).
 */
class TallkitDocsCommand extends Command
{
    protected $signature = 'tallkit:docs
        {--ref=main : The branch or tag to download}
        {--soft : Warn instead of failing when the docs cannot be updated}';

    protected $description = 'Download the TALLKit docs from GitHub into TALLKIT_DOCS_PATH';

    protected const ARCHIVE = 'https://codeload.github.com/datalogix/tallkit/tar.gz/%s';

    public function handle(): int
    {
        $folder = config('app.tallkit_docs');

        if (! $folder) {
            return $this->failWith('TALLKIT_DOCS_PATH is empty: set it to the folder the docs go to (storage/app/tallkit-docs by default).');
        }

        $target = str_starts_with($folder, '/') ? $folder : base_path($folder);
        $repository = $this->repositoryOf($target);

        // A local clone of TALLKit (TALLKIT_DOCS_PATH=../tallkit/docs) is never overwritten.
        if ($repository !== null && $repository !== realpath(base_path())) {
            return $this->failWith("{$folder} is in the git repository {$repository}: the docs are read from there, not downloaded.");
        }

        $ref = (string) $this->option('ref');
        // A new path each run: PharData keeps the archives it opened, by path, for the whole process.
        $work = storage_path('framework/tallkit-docs-'.Str::random(8));

        try {
            File::ensureDirectoryExists($work);

            $response = Http::timeout(60)->get(sprintf(self::ARCHIVE, $ref));

            if ($response->failed()) {
                return $this->failWith("GitHub answered {$response->status()} for the ref [{$ref}].");
            }

            File::put($work.'/docs.tar.gz', $response->body());

            // The archive holds one folder (tallkit-<ref>/) with the whole repository.
            (new PharData($work.'/docs.tar.gz'))->extractTo($work.'/extracted');
            $docs = File::glob($work.'/extracted/*/docs')[0] ?? null;

            if (! $docs || DocFiles::all($docs) === []) {
                return $this->failWith("No docs found in the ref [{$ref}].");
            }

            // The site renders the installed release, so it keeps the release's docs, each replaced by the
            // ref's when that component's code is the same in both (a guide has none): a component the
            // release does not have yet stays out, and a doc of changed code waits for the next release.
            $installed = base_path('vendor/datalogix/tallkit');
            $count = $fresh = 0;
            File::ensureDirectoryExists($work.'/docs');

            // Each doc keeps its place (the root or a subfolder: DocFiles) in the folder it comes from.
            foreach (DocFiles::all($installed.'/docs') as $slug => $file) {
                $fromRef = DocFiles::find($docs, $slug);
                [$root, $source] = $fromRef !== null && $this->code(dirname($docs), $slug) === $this->code($installed, $slug) ? [$docs, $fromRef] : [$installed.'/docs', $file];
                File::ensureDirectoryExists(dirname($copy = $work.'/docs/'.DocFiles::relative($root, $source)));
                File::copy($source, $copy);
                $count++;
                $fresh += $root === $docs ? 1 : 0;
            }

            // The index (the guides' order in the menu) has no code either: the ref's, else the release's.
            foreach ([$docs, $installed.'/docs'] as $root) {
                if (File::exists($root.'/README.md')) {
                    File::copy($root.'/README.md', $work.'/docs/README.md');

                    break;
                }
            }

            $docs = $work.'/docs';

            // Swapped in place of the old folder at the end, so a page never reads half of them.
            File::deleteDirectory($target.'.old');

            if (File::isDirectory($target)) {
                File::moveDirectory($target, $target.'.old');
            }

            File::ensureDirectoryExists(dirname($target));
            File::moveDirectory($docs, $target);
            File::deleteDirectory($target.'.old');
        } catch (Throwable $e) {
            return $this->failWith('Could not update the docs: '.$e->getMessage());
        } finally {
            File::deleteDirectory($work);
        }

        $this->info("{$count} docs in {$folder}: {$fresh} from [{$ref}], the others from the installed release.");

        return self::SUCCESS;
    }

    /**
     * The hash of each file of a component's code (its views and its script), by path.
     *
     * @return array<string, string>
     */
    protected function code(string $root, string $slug): array
    {
        $views = $root.'/resources/views/'.$slug;

        return collect(File::isDirectory($views) ? File::allFiles($views) : [])
            ->map->getPathname()
            ->push($root.'/resources/js/components/'.$slug.'.js')
            ->filter(fn (string $path) => File::isFile($path))
            ->mapWithKeys(fn (string $path) => [Str::after($path, $root) => md5_file($path)])
            ->sortKeys()
            ->all();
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

    protected function failWith(string $message): int
    {
        if ($this->option('soft')) {
            $this->warn($message.' The site keeps the docs it has.');

            return self::SUCCESS;
        }

        $this->error($message);

        return self::FAILURE;
    }
}
