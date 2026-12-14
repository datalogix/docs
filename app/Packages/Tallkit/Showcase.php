<?php

namespace App\Packages\Tallkit;

use App\Support\DocFiles;
use App\Support\ProductDocs;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * The site map: guides, layouts and components, read from resources/views/packages/tallkit/pages and the TALLKit docs.
 */
class Showcase
{
    /**
     * Categories, used as filters on the components index.
     */
    protected const CATEGORIES = [
        'Actions' => ['button', 'link', 'copyable', 'submit', 'dropdown', 'menu', 'context', 'command', 'danger-zone'],
        'Forms' => [
            'form', 'field', 'fieldset', 'label', 'legend', 'error', 'input', 'textarea', 'password', 'money',
            'credit-card', 'otp', 'select', 'combobox', 'autocomplete', 'listbox', 'checkbox', 'radio', 'switch',
            'toggle', 'slider', 'rating', 'range', 'date-picker', 'time-picker', 'datetime-picker', 'phone', 'color-picker', 'upload', 'address', 'clearable',
            'terms', 'composer', 'similar',
        ],
        'Editors' => ['tiptap', 'quill', 'tinymce', 'editorjs', 'highlightjs', 'code', 'preview', 'pretty-print-json'],
        'Data display' => [
            'table', 'list', 'data-list', 'card', 'accordion', 'avatar', 'badge', 'status', 'kbd', 'icon', 'display', 'time',
            'progress', 'skeleton', 'timeline', 'kanban', 'item', 'flag', 'carousel', 'calendar', 'full-calendar',
        ],
        'Charts' => ['chart', 'apexcharts', 'chartjs', 'echarts', 'frappe-charts', 'google'],
        'Feedback' => ['alert', 'toast', 'notification', 'modal', 'popover', 'loading', 'empty', 'loadable', 'fetchable'],
        'Navigation' => ['nav', 'breadcrumb', 'pagination', 'tab', 'stepper', 'sidebar', 'toc'],
        'Layout' => [
            'layout', 'page', 'header', 'main', 'aside', 'footer', 'container', 'section', 'content', 'heading',
            'text', 'separator', 'spacer', 'element', 'brand', 'appearance', 'transition',
        ],
    ];

    /**
     * Shown in the "Layouts" group of the menu instead of "Components".
     */
    protected const LAYOUTS = ['layout', 'sidebar', 'header'];

    /**
     * The site's own guide, after `configuration` in the menu: the Blaze benchmark
     * (resources/views/packages/tallkit/blaze.blade.php, data from the package's scripts/bench-blaze.php).
     */
    protected const BLAZE = ['slug' => 'blaze', 'label' => 'Blaze benchmark', 'href' => '/docs/blaze', 'description' => ''];

    /**
     * Guides in menu order (slug => label), while the docs have no README.md to list them.
     */
    protected const GUIDES = [
        'introduction' => 'Introduction',
        'installation' => 'Installation',
        'scripts' => 'Scripts & assets',
        'configuration' => 'Configuration',
        'blaze' => 'Blaze benchmark',
        'colors' => 'Colors & theming',
        'shared-props' => 'Shared props',
        'javascript' => 'JavaScript',
        'php' => 'PHP helpers',
        'html' => 'HTML document',
    ];

    /**
     * Slugs of every component, sorted: each doc with a Usage section (the guides aside).
     *
     * @return Collection<int, string>
     */
    public static function slugs(): Collection
    {
        return once(fn () => collect(DocFiles::all(ComponentDocs::folder()))
            ->filter(fn (string $path) => preg_match('/^## Usage$/m', (string) file_get_contents($path)))
            ->keys()
            ->reject(fn (string $slug) => array_key_exists($slug, self::GUIDES))
            ->sort()
            ->values());
    }

    /**
     * Every component page, in alphabetical order of its title.
     *
     * @return Collection<int, array{slug: string, label: string, href: string, category: string, description: string}>
     */
    public static function components(): Collection
    {
        // Reads every doc, so it is kept until a page or a doc is added or removed (both folders'
        // mtime) or the docs are downloaded again (a new folder), and read once per request.
        return once(fn () => collect(ComponentDocs::remember(
            'showcase:components',
            collect([resource_path('views/packages/tallkit/pages'), __FILE__])
                ->map(fn (string $path) => file_exists($path) ? filemtime($path) : 0)
                ->push(DocFiles::stamp(ComponentDocs::folder()))
                ->implode(':'),
            fn () => static::slugs()
                ->map(fn (string $slug) => [
                    'slug' => $slug,
                    'label' => ComponentDocs::meta($slug)['title'] ?? Str::headline($slug),
                    'href' => '/components/'.$slug,
                    'category' => static::category($slug),
                    'description' => ComponentDocs::meta($slug)['summary'] ?? '',
                ])
                ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->all(),
        )));
    }

    /**
     * The menu: guides, layouts and components, each a list of links.
     *
     * @return array<string, Collection<int, array<string, string>>>
     */
    public static function menu(): array
    {
        $components = static::components();

        return [
            ...static::guideGroups(),
            'Layouts' => $components->whereIn('slug', self::LAYOUTS)->values(),
            'Components' => $components->whereNotIn('slug', self::LAYOUTS)->values(),
        ];
    }

    /**
     * The previous and next pages, in menu order.
     *
     * @return array{0: ?array<string, string>, 1: ?array<string, string>}
     */
    public static function siblings(string $href): array
    {
        $pages = collect(static::menu())->flatten(1)->values();
        $index = $pages->search(fn (array $page) => $page['href'] === $href);

        if ($index === false) {
            return [null, null];
        }

        return [$index > 0 ? $pages->get($index - 1) : null, $pages->get($index + 1)];
    }

    /**
     * Every guide, in menu order.
     *
     * @return Collection<int, array{slug: string, label: string, href: string}>
     */
    public static function guides(): Collection
    {
        return collect(static::guideGroups())->flatten(1)->values();
    }

    /**
     * The guides grouped as the docs' README.md lists them (its links to a component page left out, the
     * Blaze benchmark after `configuration`), or under "Guides" in the order of GUIDES without it.
     *
     * @return array<string, Collection<int, array<string, string>>>
     */
    public static function guideGroups(): array
    {
        return once(function () {
            if (! ComponentDocs::exists('README')) {
                return ['Guides' => collect(self::GUIDES)
                    ->filter(fn (string $label, string $slug) => $slug === 'blaze' || ComponentDocs::exists($slug))
                    ->map(fn (string $label, string $slug) => ['slug' => $slug, 'label' => $label, 'href' => '/docs/'.$slug])
                    ->values()];
            }

            $pages = static::slugs();
            $groups = collect(ProductDocs::menu('tallkit'))
                ->map(fn (Collection $guides) => $guides->reject(fn (array $guide) => $pages->contains($guide['slug']))->values())
                ->filter->isNotEmpty();

            $group = $groups->search(fn (Collection $guides) => $guides->contains('slug', 'configuration'));

            if ($group !== false) {
                $guides = $groups[$group];
                $guides->splice($guides->search(fn (array $guide) => $guide['slug'] === 'configuration') + 1, 0, [self::BLAZE]);
            } else {
                $groups->put('Guides', ($groups->get('Guides') ?? collect())->push(self::BLAZE));
            }

            return $groups->all();
        });
    }

    public static function isGuide(string $slug): bool
    {
        return static::guides()->contains('slug', $slug);
    }

    /**
     * @return array<int, string>
     */
    public static function categories(): array
    {
        return array_keys(self::CATEGORIES);
    }

    public static function category(string $slug): string
    {
        foreach (self::CATEGORIES as $category => $slugs) {
            if (in_array($slug, $slugs, true)) {
                return $category;
            }
        }

        return 'Other';
    }
}
