<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Throwable;

/**
 * Reads the docs/ folder of a documented product (config/products.php): its menu, from
 * docs/README.md (each `## ` a group, each `- [Label](slug.md): text` a page), and each guide.
 * Links between its docs become site URLs, and a GitHub link to another product's doc goes to
 * that product's site.
 */
class ProductDocs
{
    public static function folder(string $product): string
    {
        return Products::site($product)->folder();
    }

    /**
     * The doc's file: at the root of the folder or in a subfolder (DocFiles), found by its slug.
     */
    public static function path(string $product, string $slug): string
    {
        return DocFiles::find(static::folder($product), $slug) ?? static::folder($product).'/'.$slug.'.md';
    }

    public static function exists(string $product, string $slug): bool
    {
        return $slug !== 'README' && DocFiles::find(static::folder($product), $slug) !== null;
    }

    /**
     * The menu: groups of pages in the order of docs/README.md. Without it, every doc A-Z.
     *
     * @return array<string, Collection<int, array{slug: string, label: string, href: string, description: string}>>
     */
    public static function menu(string $product): array
    {
        // `$base` is part of what once() keeps the menu by: its links depend on it.
        $base = Products::base($product);

        return once(fn () => static::readMenu($product, $base));
    }

    /**
     * @return array<string, Collection<int, array{slug: string, label: string, href: string, description: string}>>
     */
    protected static function readMenu(string $product, string $base): array
    {
        $index = static::folder($product).'/README.md';

        if (! File::exists($index)) {
            $pages = collect(DocFiles::all(static::folder($product)))
                ->keys()
                ->map(fn (string $slug) => static::page($base, $slug, static::title($product, $slug), ''))
                ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            return $pages->isEmpty() ? [] : ['Docs' => $pages];
        }

        $menu = [];
        $group = 'Docs';

        foreach (preg_split('/\R/', File::get($index)) as $line) {
            if (preg_match('/^## (.+)$/', $line, $match)) {
                $group = trim($match[1]);
            } elseif (preg_match('/^- \[([^\]]+)\]\((?:[\w.-]+\/)*([\w-]+)\.md\)(?::\s*(.*))?$/', $line, $match) && static::exists($product, $match[2])) {
                $menu[$group] ??= collect();
                $menu[$group]->push(static::page($base, $match[2], $match[1], static::plain($match[3] ?? '')));
            }
        }

        return $menu;
    }

    /**
     * @return array{slug: string, label: string, href: string, description: string}
     */
    protected static function page(string $base, string $slug, string $label, string $description): array
    {
        return ['slug' => $slug, 'label' => $label, 'href' => $base.'/docs/'.$slug, 'description' => $description];
    }

    /**
     * The first page of the menu, where the product's home goes.
     */
    public static function firstHref(string $product): ?string
    {
        return collect(static::menu($product))->flatten(1)->first()['href'] ?? null;
    }

    /**
     * The path of every page of a product, for its sitemap: its home and index, when it has them, and its menu.
     *
     * @return Collection<int, string>
     */
    public static function paths(string $product): Collection
    {
        $site = Products::site($product);

        return collect($site->pages())
            ->merge(collect($site->menu())->flatten(1)->pluck('href'))
            ->unique()
            ->values();
    }

    /**
     * Where a doc is edited: its file on GitHub, on the branch the site reads. Null when the page has no doc.
     */
    public static function editUrl(string $product, string $slug): ?string
    {
        if (! static::exists($product, $slug)) {
            return null;
        }

        $item = Products::get($product);

        return 'https://github.com/'.$item['repository'].'/edit/'.($item['ref'] ?? 'main').'/docs/'.DocFiles::relative(static::folder($product), static::path($product, $slug));
    }

    /**
     * The previous and next pages, in menu order.
     *
     * @return array{0: ?array<string, string>, 1: ?array<string, string>}
     */
    public static function siblings(string $product, string $href): array
    {
        $pages = collect(Products::site($product)->menu())->flatten(1)->values();
        $index = $pages->search(fn (array $page) => $page['href'] === $href);

        if ($index === false) {
            return [null, null];
        }

        return [$index > 0 ? $pages->get($index - 1) : null, $pages->get($index + 1)];
    }

    /**
     * A guide as HTML with its title and intro (the text before the first heading or code block)
     * apart, parsed once per version of its file.
     *
     * @return array{title: string, intro: string, html: string, live: array<string, string>, views: array<string, string>, code: array<string, string>, collapsed: array<string, true>}|null
     */
    public static function guide(string $product, string $slug): ?array
    {
        if (! static::exists($product, $slug)) {
            return null;
        }

        $path = static::path($product, $slug);

        return Markdown::remember(
            'product-guide:'.Products::base($product).$product.':'.$slug,
            File::lastModified($path).':'.filemtime(__FILE__).':'.Markdown::version(),
            fn () => static::parse($product, $slug, File::get($path)),
        );
    }

    /**
     * @return array{title: string, intro: string, html: string, live: array<string, string>, views: array<string, string>, code: array<string, string>, collapsed: array<string, true>}
     */
    protected static function parse(string $product, string $slug, string $markdown): array
    {
        $markdown = static::links($product, str_replace("\r\n", "\n", $markdown));

        // A ```php live block becomes a marker where the page runs it (liveExamples), or shows its code
        // (`code`, as HTML) when it doesn't run. ```php live collapsed shows the table with its code folded.
        $live = [];
        $views = [];
        $collapsed = [];

        // A ```blade block right above a ```php live block may be the view of the Livewire component the
        // block is the state of (Site::runsBladeExamples): the two run together.
        if (Products::site($product)->runsBladeExamples()) {
            $markdown = preg_replace_callback('/^```blade[ \t]*\n((?:(?!```).*\n)*)```[ \t]*\n\s*```php live[ \t]*\n((?:(?!```).*\n)*)```[ \t]*$/m', function (array $match) use (&$live, &$views) {
                $live[$id = substr(md5($match[1].$match[2]), 0, 12)] = $match[2];
                $views[$id] = $match[1];

                return "LIVEEXAMPLE{$id}";
            }, $markdown);
        }

        $markdown = preg_replace_callback('/^```php live( collapsed)?[ \t]*\n(.*?)^```[ \t]*$/ms', function (array $match) use (&$live, &$collapsed) {
            $live[$id = substr(md5($match[2]), 0, 12)] = $match[2];

            if ($match[1] !== '') {
                $collapsed[$id] = true;
            }

            return "LIVEEXAMPLE{$id}";
        }, $markdown);
        $title = preg_match('/^# (.+)$/m', $markdown, $match) ? trim($match[1]) : Str::headline($slug);
        $body = ltrim(preg_replace('/^# .+\n/m', '', $markdown, 1));
        [$intro, $rest] = array_pad(preg_split('/^(?=#{2,} |```)/m', $body, 2), 2, '');

        return [
            'title' => $title,
            'intro' => Markdown::html(trim($intro)),
            'html' => preg_replace('/<p>LIVEEXAMPLE(\w+)<\/p>/', '<!--live:$1-->', Markdown::html($rest)),
            'live' => $live,
            'views' => $views,
            'code' => collect($live)->map(fn (string $code, string $id) => Markdown::html((isset($views[$id]) ? "```blade\n{$views[$id]}```\n\n" : '')."```php\n{$code}```"))->all(),
            'collapsed' => $collapsed,
        ];
    }

    /**
     * The Livewire component running a live block of a product's docs, null to show it as code only
     * (the product runs none, or its package is not installed here).
     */
    public static function liveComponent(string $product, string $code): ?string
    {
        $runner = Products::get($product)['live'] ?? null;

        return $runner && $code !== '' ? app($runner)->component($code) : null;
    }

    /**
     * Each live block of a guide that runs, by its id: its HTML and the code shown with it (the
     * runner's `code()`). Rendered before the page: a view that fails flushes Blade's state
     * (View::render), which would break a page being rendered.
     *
     * @param  array{live: array<string, string>, views?: array<string, string>}  $guide
     * @return array<string, array{html: string, code: string, preview?: string}>
     */
    public static function liveExamples(string $product, array $guide): array
    {
        return collect($guide['live'])
            ->map(function (string $code, string $id) use ($product, $guide) {
                if (isset($guide['views'][$id])) {
                    $example = Products::site($product)->bladeExample($guide['views'][$id], $code);
                    $html = static::mountExample($example['component'] ?? null, 'live-'.$id);

                    return $html === null ? null : ['html' => $html, 'code' => ExampleCode::livewire($code, $guide['views'][$id]), 'preview' => $example['preview']];
                }

                $html = static::liveExample($product, $code, 'live-'.$id);

                return $html === null ? null : ['html' => $html, 'code' => app(Products::get($product)['live'])->code($code)];
            })
            ->filter()
            ->all();
    }

    /**
     * The HTML of a live block running, or null to show it as code only: an example that fails (a
     * package it needs is missing here) is reported and leaves its page whole.
     */
    public static function liveExample(string $product, string $code, string $key): ?string
    {
        try {
            return static::mountExample(static::liveComponent($product, $code), $key);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * The HTML of a live example's component, or null (no component, or one that fails: reported).
     */
    protected static function mountExample(?string $component, string $key): ?string
    {
        try {
            return $component ? Livewire::mount($component, [], $key) : null;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    protected static function title(string $product, string $slug): string
    {
        return preg_match('/^# (.+)$/m', File::get(static::path($product, $slug)), $match) ? trim($match[1]) : Str::headline($slug);
    }

    /**
     * Markdown as plain text (for the menu descriptions and the search).
     */
    protected static function plain(string $markdown): string
    {
        return trim(preg_replace(['/\[([^\]]*)\]\([^)]*\)/', '/[`*_]/'], ['$1', ''], $markdown));
    }

    /**
     * The links of a doc, in its markdown: one to another doc of the product (`columns.md#editable-cells`)
     * becomes its page, and a GitHub link to a doc of another product (`.../tallkit/blob/main/docs/table.md`)
     * goes to that product's site.
     */
    public static function links(string $product, string $markdown): string
    {
        return preg_replace_callback(
            '/\]\(((?:https:\/\/github\.com\/([\w.-]+\/[\w.-]+)\/blob\/[^\/)]+\/docs\/)?(?:[\w.-]+\/)*([\w-]+)\.md(#[^)\s]*)?)\)/',
            function (array $match) use ($product) {
                [, $href, $repository, $slug] = $match;
                $anchor = $match[4] ?? '';
                $target = $repository !== '' ? Products::forRepository($repository) : $product;

                return match (true) {
                    // The index (README.md, at the root of docs/) is the menu, not a page.
                    $target === null, $slug === 'README' => ']('.$href.')',
                    default => ']('.($target === $product ? '' : Products::origin($target)).Products::site($target)->docUrl($slug, $anchor).')',
                };
            },
            $markdown,
        );
    }
}
