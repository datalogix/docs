<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * The Markdown files of a package's docs/ folder, at its root or one subfolder down
 * (`docs/columns/column-types.md`, `docs/components/button.md`): the folders only organize the
 * repository, a doc is found by its file name (its slug), which is unique across them. The
 * README.md at the root is the index, not a doc.
 */
class DocFiles
{
    /**
     * The path of the doc named `$slug`, or null when there is none.
     */
    public static function find(string $folder, string $slug): ?string
    {
        if (preg_match('/^[\w-]+$/', $slug) !== 1) {
            return null;
        }

        $path = $folder.'/'.$slug.'.md';

        return is_file($path) ? $path : (File::glob($folder.'/*/'.$slug.'.md')[0] ?? null);
    }

    /**
     * Every doc, by slug, its root README.md aside.
     *
     * @return array<string, string>
     */
    public static function all(string $folder): array
    {
        return collect([...File::glob($folder.'/*.md'), ...File::glob($folder.'/*/*.md')])
            ->reject(fn (string $path) => $path === $folder.'/README.md')
            ->mapWithKeys(fn (string $path) => [basename($path, '.md') => $path])
            ->all();
    }

    /**
     * The path of a doc relative to its folder (`columns/column-types.md`), to copy it elsewhere.
     */
    public static function relative(string $folder, string $path): string
    {
        return Str::after($path, rtrim($folder, '/').'/');
    }

    /**
     * Changes when a doc is added to or removed from the folder or one of its subfolders.
     */
    public static function stamp(string $folder): string
    {
        return collect([$folder, ...File::glob($folder.'/*', GLOB_ONLYDIR)])
            ->map(fn (string $path) => is_dir($path) ? filemtime($path) : 0)
            ->implode(':');
    }
}
