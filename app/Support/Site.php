<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * How a package's site is put together: by default, the guides of its docs/ folder. A package whose site
 * differs extends it in App\Packages\<Package>\Site, found by its name (config/products.php), and replaces
 * only what is its own, so the shared code never asks which package it is showing.
 */
class Site
{
    /**
     * @param  array<string, mixed>  $product
     */
    public function __construct(public readonly string $key, protected readonly array $product) {}

    /**
     * The link to a path of its site, which starts with `/<package>` on a host no package claims. Every link
     * of the site goes through here.
     */
    public function href(string $path): string
    {
        $base = Products::base($this->key);

        return $path === '/' && $base !== '' ? $base : $base.$path;
    }

    /**
     * The folder its docs are read from.
     */
    public function folder(): string
    {
        $folder = (string) $this->product['docs'];

        return str_starts_with($folder, '/') ? $folder : base_path($folder);
    }

    /**
     * Where the code a doc describes is in the package's repository, `{slug}` being the doc's. When there
     * is any, docs:pull takes a doc of the branch only while its code is the installed release's.
     *
     * @return array<int, string>
     */
    public function code(): array
    {
        return [];
    }

    /**
     * The menu: groups of pages.
     *
     * @return array<string, Collection<int, array<string, mixed>>>
     */
    public function menu(): array
    {
        return ProductDocs::menu($this->key);
    }

    /**
     * The pages outside the menu, for the sitemap: its home, when its routes have one.
     *
     * @return array<int, string>
     */
    public function pages(): array
    {
        return isset($this->product['routes']) ? [$this->href('/')] : [];
    }

    /**
     * Where the brand links to.
     */
    public function home(): string
    {
        return isset($this->product['routes']) ? $this->href('/') : $this->firstGuide();
    }

    /**
     * The title of its home.
     */
    public function title(): string
    {
        return $this->product['name'];
    }

    /**
     * The links of the top bar, by label: a plugin's end with its parent's site.
     *
     * @return array<string, string>
     */
    public function links(): array
    {
        $parent = Products::get((string) ($this->product['parent'] ?? ''));

        return ['Docs' => $this->firstGuide(), ...($parent ? [$parent['name'] => (string) Products::url($parent['key'])] : [])];
    }

    /**
     * Whether its pages are kept whole (PageCache): not when their examples show data that visitors change.
     */
    public function cachesPages(): bool
    {
        return true;
    }

    /**
     * The Blade component of its logo, or null for its `icon` on the site's square.
     */
    public function logo(): ?string
    {
        return null;
    }

    /**
     * The address of its favicon: by default its `icon` on the site's square, like its logo.
     */
    public function favicon(): string
    {
        return static::iconFavicon($this->product['icon'] ?? 'mdi:package-variant-closed');
    }

    /**
     * An icon on the site's square, as a favicon written in the page (a data: URL), so it works on every host.
     */
    public static function iconFavicon(string $icon): string
    {
        $svg = (string) view('site.favicon', ['icon' => $icon])->render();

        return 'data:image/svg+xml,'.rawurlencode(trim(preg_replace('/>\s+</', '><', $svg)));
    }

    /**
     * What the search lists before anything is typed.
     */
    public function searchLabel(): string
    {
        return 'Guides';
    }

    /**
     * The icon of a page in the search.
     */
    public function pageIcon(string $href): string
    {
        return 'mdi:book-open-page-variant-outline';
    }

    /**
     * The page of a doc (`$anchor` with its `#`, or empty).
     */
    public function docUrl(string $slug, string $anchor = ''): string
    {
        return $this->href('/docs/'.$slug.$anchor);
    }

    /**
     * The anchor of a doc's heading on its page, `$parent` being the `##` it is under and `$first` whether
     * it comes right after it, with no text between them.
     */
    public function anchor(string $href, string $parent, string $heading, bool $first): string
    {
        return Str::slug($heading);
    }

    /**
     * Whether a ```blade block of a guide right above a ```php live one is its view: the two run together,
     * through bladeExample().
     */
    public function runsBladeExamples(): bool
    {
        return false;
    }

    /**
     * The Livewire component of such a pair (null to show its code only) and the classes of its preview.
     *
     * @return array{component: ?string, preview: string}|null
     */
    public function bladeExample(string $blade, string $php): ?array
    {
        return null;
    }

    protected function firstGuide(): string
    {
        return ProductDocs::firstHref($this->key) ?? $this->href('/');
    }
}
