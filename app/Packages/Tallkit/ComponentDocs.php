<?php

namespace App\Packages\Tallkit;

use App\Support\DocFiles;
use Closure;
use DOMDocument;
use DOMText;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\InlinesOnly\InlinesOnlyExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;
use Throwable;

/**
 * Reads the TALLKit docs (vendor/datalogix/tallkit/docs/<slug>.md, or the folder in TALLKIT_DOCS_PATH): a component's
 * title, intro, anatomy and reference (props, slots, events and prefixes grouped per tag), the
 * other sections as HTML, and the guides.
 */
class ComponentDocs
{
    /**
     * Variables a Blade example may use without the page defining them.
     */
    protected const KNOWN_VARIABLES = ['loop', 'errors'];

    /**
     * Sections whose table moves into the reference of each tag; the prose around it stays.
     */
    protected const TAG_TABLES = ['Slots' => 'slots', 'Events' => 'events', 'Customization' => 'prefixes'];

    /**
     * A markdown table: consecutive lines starting with "|".
     */
    protected const TABLE_PATTERN = '/(?:^\|.*(?:\n|$))+/m';

    /**
     * @var array<string, array<string, mixed>|null>
     */
    protected static array $cache = [];

    /**
     * @var array<string, array{title: string, summary: string}|null>
     */
    protected static array $meta = [];

    protected static ?MarkdownConverter $block = null;

    protected static ?MarkdownConverter $inline = null;

    /**
     * The folder of the docs: TALLKIT_DOCS_PATH, or the installed release's until it exists
     * (php artisan tallkit:docs not run yet).
     */
    public static function folder(): string
    {
        $folder = config('app.tallkit_docs');
        $folder = $folder ? (str_starts_with($folder, '/') ? $folder : base_path($folder)) : null;

        return $folder && is_dir($folder) ? $folder : base_path('vendor/datalogix/tallkit/docs');
    }

    /**
     * A doc's file, in the folder or one of its subfolders (`components/`, `guides/`): see DocFiles.
     */
    public static function path(string $slug): string
    {
        return DocFiles::find(static::folder(), $slug) ?? static::folder().'/'.$slug.'.md';
    }

    public static function exists(string $slug): bool
    {
        return File::exists(static::path($slug));
    }

    /**
     * @return array{
     *     slug: string,
     *     title: string,
     *     intro: string,
     *     anatomy: ?string,
     *     examples: array<int, array{title: string, description: string, blade: string, php: ?string, live: bool, component: bool}>,
     *     reference: array<int, array{title: string, tags: array<int, string>, props: array<int, array<string, string>>, note: string, slots: array<int, array<string, string>>, events: array<int, array<string, string>>, prefixes: array<int, array<string, string>>}>,
     *     sections: array<int, array{id: string, title: string, html: string}>,
     *     related: array<int, array{href: string, label: string, text: string}>,
     * }|null
     */
    public static function get(string $slug): ?array
    {
        if (array_key_exists($slug, static::$cache)) {
            return static::$cache[$slug];
        }

        if (! static::exists($slug)) {
            return static::$cache[$slug] = null;
        }

        return static::$cache[$slug] = static::remember('component-docs:'.$slug, static::version($slug), fn () => static::parse($slug, File::get(static::path($slug))));
    }

    /**
     * Title and first sentence of the intro as plain text, without rendering the markdown
     * (for the menu and the index, which list every component).
     *
     * @return array{title: string, summary: string}|null
     */
    public static function meta(string $slug): ?array
    {
        if (array_key_exists($slug, static::$meta)) {
            return static::$meta[$slug];
        }

        if (! static::exists($slug)) {
            return static::$meta[$slug] = null;
        }

        $head = Str::before(File::get(static::path($slug)), "\n## ");
        $title = preg_match('/^# (.+)$/m', $head, $match) ? trim($match[1]) : Str::headline($slug);
        $intro = trim(preg_replace(['/^# .+$/m', '/^```.*?```/ms'], '', $head));
        $paragraph = Str::of($intro)->before("\n\n")->replace("\n", ' ')->replaceMatches('/[`*_]|\[([^\]]*)\]\([^)]*\)/', '$1');

        return static::$meta[$slug] = [
            'title' => $title,
            'summary' => $paragraph->match('/^.*?[.!?](?=\s|$)/')->whenEmpty(fn () => $paragraph)->limit(140)->toString(),
        ];
    }

    /**
     * The cached value of a key, computed again when its version changes. One entry per key, so
     * the versions left behind by each deploy do not pile up in the cache.
     */
    public static function remember(string $key, string $version, Closure $callback): mixed
    {
        $cached = Cache::get($key);

        if (is_array($cached) && ($cached['version'] ?? null) === $version) {
            return $cached['value'];
        }

        Cache::forever($key, ['version' => $version, 'value' => $value = $callback()]);

        return $value;
    }

    /**
     * The version of a parsed doc: changes with the doc, this class and the package's tk:code
     * (which renders the code blocks), so a new TALLKit release or a change here parses again.
     */
    protected static function version(string $slug): string
    {
        return File::lastModified(static::path($slug)).':'.filemtime(__FILE__).':'.filemtime(base_path('vendor/datalogix/tallkit/resources/views/code/code.blade.php'));
    }

    /**
     * @return array<string, mixed>
     */
    protected static function parse(string $slug, string $markdown): array
    {
        $markdown = str_replace("\r\n", "\n", $markdown);

        [$head, $body] = array_pad(preg_split('/^(?=## )/m', $markdown, 2), 2, '');

        preg_match('/^# (.+)$/m', $head, $title);
        preg_match('/^```\n(.*?)```/ms', $head, $anatomy);

        $intro = preg_replace(['/^# .+$/m', '/^```.*?```/ms'], '', $head);

        $docs = [
            'slug' => $slug,
            'title' => trim($title[1] ?? Str::headline($slug)),
            'intro' => static::markdown(trim($intro)),
            'anatomy' => isset($anatomy[1]) ? rtrim($anatomy[1]) : null,
            'examples' => [],
            'reference' => [],
            'sections' => [],
            'related' => [],
        ];

        $tables = [];

        foreach (preg_split('/^(?=## )/m', $body, -1, PREG_SPLIT_NO_EMPTY) as $section) {
            [$heading, $content] = array_pad(explode("\n", $section, 2), 2, '');
            $heading = trim(Str::after($heading, '## '));

            if ($heading === 'Usage') {
                $docs['examples'] = static::examples($content);

                continue;
            }

            if ($heading === 'Props') {
                $docs['reference'] = static::props($content);

                continue;
            }

            if ($heading === 'Related') {
                $docs['related'] = static::related($content);

                continue;
            }

            if (isset(self::TAG_TABLES[$heading])) {
                [$rows, $rest] = static::extractTable($content);

                // Moved into the reference only when every row names one tag (or none); a table for
                // "all" tags or for several at once stays in its section, as the docs write it.
                if ($rows && collect($rows)->every(fn (array $row) => preg_match('/^(tk:[\w.-]+)?$/', trim(strip_tags($row['tag'] ?? ''))))) {
                    [$tables[self::TAG_TABLES[$heading]], $content] = [$rows, $rest];
                }
            }

            if (trim($content) !== '') {
                $docs['sections'][] = [
                    'id' => Str::slug($heading),
                    'title' => $heading,
                    'html' => static::markdown($content),
                ];
            }
        }

        foreach ($tables as $key => $rows) {
            foreach ($rows as $row) {
                $tag = trim(strip_tags($row['tag'] ?? ''));
                $index = static::referenceIndex($docs['reference'], $tag);

                if ($index === null) {
                    $docs['reference'][] = static::group($tag, [$tag]);
                    $index = array_key_last($docs['reference']);
                }

                unset($row['tag']);
                $docs['reference'][$index][$key][] = $row;
            }
        }

        return $docs;
    }

    /**
     * The examples of the Usage section: the text before the first `###` is the demo, then one
     * example per `###` heading, with its Blade blocks joined, its PHP blocks (the Livewire state)
     * and the prose around them as the description. A ```php live block is the whole state of a
     * Livewire component the site runs the example in (`component`, see LiveExamples).
     *
     * @return array<int, array{title: string, description: string, blade: string, php: ?string, live: bool, component: bool}>
     */
    protected static function examples(string $content): array
    {
        return collect(preg_split('/^(?=### )/m', $content, -1, PREG_SPLIT_NO_EMPTY))
            ->map(function (string $chunk) {
                $title = preg_match('/^### (.+)$/m', $chunk, $match) ? trim($match[1]) : 'Usage';
                // ```blade static is shown as code only, never run: an example that needs what the site doesn't have.
                preg_match_all('/^```blade( static)?[ \t]*\n(.*?)^```/ms', $chunk, $blade);
                preg_match_all('/^```php( live)?[ \t]*\n(.*?)^```/ms', $chunk, $php);
                $static = in_array(' static', $blade[1], true);
                $blade = rtrim(implode("\n", $blade[2]));
                $description = trim(preg_replace(['/^### .+$/m', '/^```.*?^```\n?/ms'], '', $chunk));

                return [
                    'title' => $title,
                    'description' => $description === '' ? '' : static::markdown($description),
                    'blade' => $blade,
                    'php' => $php[2] ? rtrim(implode("\n", $php[2])) : null,
                    'live' => $blade !== '' && ! $static && static::isLive($blade),
                    'component' => $blade !== '' && ! $static && in_array(' live', $php[1], true),
                ];
            })
            ->filter(fn (array $example) => $example['blade'] !== '' || $example['description'] !== '')
            ->values()
            ->all();
    }

    /**
     * Whether an example renders on its own: it reads no variable the page does not have (a
     * `$users` from the controller, `$this` from a Livewire component) and calls no Livewire
     * action or property (`wire:click`, `wire:model`, `$wire`, an `'action' =>` item, a modal's
     * `confirm="..."`) or app class (`App\Models\...`), which the site does not have, nor a whole
     * document (`<tk:html>`, `<head>`, `<body>`), which would load Livewire and Alpine a second time.
     * The others are shown as code only, unless the page gives an example with the same title.
     */
    public static function isLive(string $blade): bool
    {
        if (preg_match('/\$wire\b|\bwire:(?!key\b)[\w.-]+|\bApp\\\\|[\'"]action[\'"]\s*=>|\bconfirm="|<tk:html\b|<(?:head|body)\b/', $blade)) {
            return false;
        }

        // PHP is read in echoes, directives (one line), bound attributes (`:items="..."`), their
        // shorthand (`:$size`) and @php blocks.
        preg_match_all('/\{\{(.*?)\}\}|\{!!(.*?)!!\}|@\w+\s*\(([^\n]*)\)|\s:(?!:)[\w.:-]+="([^"]*)"|\s:(\$\w+)|@php(.*?)@endphp/s', $blade, $matches);
        preg_match_all('/\$(\w+)/', implode(' ', array_merge(...array_slice($matches, 1))), $used);
        preg_match_all('/\bas\s+\$(\w+)(?:\s*=>\s*\$(\w+))?|\$(\w+)\s*=(?![=>])/', $blade, $defined);

        $known = array_merge(self::KNOWN_VARIABLES, ...array_slice($defined, 1));

        return array_diff($used[1], $known) === [];
    }

    /**
     * How a live doc example is laid out: text written beside the tags (`Press <tk:kbd /> to
     * search.`) flows as a paragraph; otherwise the inline elements (a badge, a button) sit side by
     * side and each block one (a field, a card, a chart) takes a full row. A whole page
     * (`min-h-screen`, `min-h-dvh`, a `tk:layout`) scrolls in a box that stands in for the browser
     * window, so its sticky and fixed parts stay inside, and a `min-h-dvh` one (centered, as the
     * sign-in and error layouts) fills the box rather than the screen; a child with its own `max-w-*` (a `tk:container`) keeps it.
     */
    public static function previewClass(string $html): string
    {
        if (preg_match('/\bmin-h-(?:screen|dvh)\b|<tk:layout\b/', $html)) {
            return 'relative block h-80 overflow-y-auto rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)] [&_.min-h-dvh]:min-h-full';
        }

        $document = new DOMDocument;
        @$document->loadHTML('<?xml encoding="utf-8"?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        foreach ($document->documentElement?->childNodes ?? [] as $node) {
            if ($node instanceof DOMText && trim($node->textContent) !== '') {
                return 'block leading-7';
            }
        }

        // A Livewire example sits in a `contents` root (LiveExamples::view()): its children are the items.
        return 'flex flex-wrap items-center gap-3 [&>:not([class*=max-w-])]:max-w-full [&>.contents>:not([class*=max-w-])]:max-w-full [&>:is(div,section,article,header,footer,main,aside,nav,form,table,ul,ol,dl,fieldset,canvas,pre)]:basis-full [&>.contents>:is(div,section,article,header,footer,main,aside,nav,form,table,ul,ol,dl,fieldset,canvas,pre)]:basis-full';
    }

    /**
     * An example's Blade without its directives (`@foreach (...)`), to lay it out before it renders.
     */
    public static function withoutDirectives(string $blade): string
    {
        return preg_replace('/@\w+(?:\s*\((?:[^()]|\((?:[^()]|\([^()]*\))*\))*\))?/', '', $blade);
    }

    /**
     * The HTML of a live example, or null when it throws (the page then shows its code only). Blade
     * keeps the example's compiled view (named by a hash of its code) for the next requests.
     */
    public static function render(string $blade): ?string
    {
        try {
            return Blade::render($blade);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * The group a table row belongs to: the one naming its tag, or the first one when the row has no tag.
     *
     * @param  array<int, array<string, mixed>>  $reference
     */
    protected static function referenceIndex(array $reference, string $tag): ?int
    {
        if ($tag === '') {
            return $reference === [] ? null : 0;
        }

        foreach ($reference as $index => $group) {
            if (in_array($tag, $group['tags'], true)) {
                return $index;
            }
        }

        return null;
    }

    /**
     * One group per `### tk:tag` heading of the Props section.
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function props(string $content): array
    {
        return collect(preg_split('/^(?=### )/m', $content, -1, PREG_SPLIT_NO_EMPTY))
            ->map(function (string $group) {
                $heading = preg_match('/^### (.+)$/m', $group, $match) ? $match[1] : '';
                preg_match_all('/`(tk:[\w.-]+)`/', $heading, $tags);
                $props = [];

                // The first table headed "Prop" is the props table; any other table (option keys,
                // defaults, extra props) stays in the note, after the prose that introduces it.
                $note = trim(preg_replace_callback(self::TABLE_PATTERN, function (array $table) use (&$props) {
                    if ($props === [] && preg_match('/^\|\s*Prop\s*\|/i', $table[0])) {
                        $props = static::table($table[0]);

                        return '';
                    }

                    return $table[0];
                }, preg_replace('/^### .+$/m', '', $group)));

                return static::group(trim(str_replace('`', '', $heading)), $tags[1], [
                    'props' => $props,
                    'note' => $note === '' ? '' : static::markdown($note),
                ]);
            })
            ->filter(fn (array $group) => $group['props'] || $group['note'])
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>  $tags
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected static function group(string $title, array $tags, array $data = []): array
    {
        return $data + [
            'title' => $title,
            'tags' => $tags,
            'props' => [],
            'note' => '',
            'slots' => [],
            'events' => [],
            'prefixes' => [],
        ];
    }

    /**
     * The links of the Related section, as cards. A line that starts with several links
     * (`- [Header](header.md), [Aside](aside.md): ...`) gives one card per link, sharing the text.
     *
     * @return array<int, array{href: string, label: string, text: string}>
     */
    protected static function related(string $content): array
    {
        preg_match_all('/^- ((?:\[[^\]]+\]\([^)]+\)(?:,\s*|\s+(?:and|or|with)\s+)?)+):?\s*(.*)$/m', $content, $lines, PREG_SET_ORDER);

        return collect($lines)
            ->flatMap(function (array $line) {
                preg_match_all('/\[([^\]]+)\]\(([^)]+)\)/', $line[1], $links, PREG_SET_ORDER);
                $text = static::inline($line[2]);

                return array_map(fn (array $link) => [
                    'href' => static::url($link[2]),
                    'label' => $link[1],
                    'text' => $text,
                ], $links);
            })
            ->all();
    }

    /**
     * Splits the first table off the content. The sentence introducing it ("To reach the parts,
     * prefix the attribute:") would point at nothing once moved, so its colon points to the
     * reference instead, keeping what the sentence says.
     *
     * @return array{0: array<int, array<string, string>>, 1: string}
     */
    protected static function extractTable(string $content): array
    {
        $rows = static::table($content);

        if ($rows === []) {
            return [[], $content];
        }

        [$before, $after] = preg_split(self::TABLE_PATTERN, $content, 2);
        $before = preg_replace('/:\s*$/', ' (listed in the Reference above).', rtrim($before));

        return [$rows, trim($before."\n\n".ltrim($after))];
    }

    /**
     * The first markdown table in the content, as rows keyed by the lowercased header.
     * Cells are inline HTML.
     *
     * @return array<int, array<string, string>>
     */
    protected static function table(string $content): array
    {
        $lines = collect(explode("\n", $content))
            ->map(fn (string $line) => trim($line))
            ->skipUntil(fn (string $line) => str_starts_with($line, '|'))
            ->takeWhile(fn (string $line) => str_starts_with($line, '|'))
            ->values();

        if ($lines->count() < 3) {
            return [];
        }

        $cells = fn (string $line) => collect(explode('|', trim(str_replace('\|', "\0", $line), '|')))
            ->map(fn (string $cell) => trim(str_replace("\0", '|', $cell)));

        $header = $cells($lines[0])->map(fn (string $cell) => Str::lower($cell));

        return $lines->slice(2)
            ->map(fn (string $line) => $header->combine(
                $cells($line)->pad($header->count(), '')->take($header->count())->map(fn (string $cell) => static::inline($cell))
            )->all())
            ->values()
            ->all();
    }

    public static function inline(string $markdown): string
    {
        static::$inline ??= static::converter(new InlinesOnlyExtension);

        return static::links(trim(static::$inline->convert($markdown)->getContent()));
    }

    public static function markdown(string $markdown): string
    {
        static::$block ??= static::converter(new CommonMarkCoreExtension, new TableExtension);

        return static::codeBlocks(static::headingIds(static::links(static::$block->convert($markdown)->getContent())));
    }

    /**
     * Renders each code block of the markdown as a tk:code titled with its language: highlighted
     * when it names one (Blade is shown as HTML), plain otherwise, always with a copy button.
     */
    protected static function codeBlocks(string $html): string
    {
        return preg_replace_callback(
            '/<pre><code(?: class="language-([\w-]+)")?>(.*?)<\/code><\/pre>/s',
            function (array $match) {
                $language = ['blade' => 'html', 'sh' => 'bash', 'shell' => 'bash'][$match[1]] ?? ($match[1] ?: null);

                return Blade::render('<tk:code :$code :$language :$title :highlight="$language !== null" copyable />', [
                    'code' => html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5),
                    'language' => $language,
                    'title' => $match[1] ?: null,
                ]);
            },
            $html,
        );
    }

    protected static function converter(object ...$extensions): MarkdownConverter
    {
        $environment = new Environment(['html_input' => 'escape', 'allow_unsafe_links' => false]);

        foreach ($extensions as $extension) {
            $environment->addExtension($extension);
        }

        return new MarkdownConverter($environment);
    }

    /**
     * Gives `<h2>` and `<h3>` an id, for the "On this page" index and anchor links.
     */
    protected static function headingIds(string $html): string
    {
        return preg_replace_callback(
            '/<(h[23])>(.*?)<\/\1>/s',
            fn (array $match) => '<'.$match[1].' id="'.Str::slug(html_entity_decode(strip_tags($match[2]))).'">'.$match[2].'</'.$match[1].'>',
            $html,
        );
    }

    /**
     * Links between docs (`button.md#props`, or a GitHub link to one) point to the site pages instead.
     */
    protected static function links(string $html): string
    {
        return preg_replace_callback(
            '/href="((?:https:\/\/github\.com\/datalogix\/tallkit\/blob\/main\/docs\/)?(?:[\w.-]+\/)*[\w-]+\.md(?:#[^"]*)?)"/',
            fn (array $match) => 'href="'.static::url($match[1]).'"',
            $html,
        );
    }

    /**
     * The site URL of a doc link (`button.md#props` → `/components/button#reference`). The props
     * table and a tag's section (`input.md#tkinputviewable`) live in the page's reference.
     */
    public static function url(string $href): string
    {
        if (! preg_match('/([\w-]+)\.md(?:#(.*))?$/', $href, $match)) {
            return $href;
        }

        [, $slug] = $match;
        $anchor = $match[2] ?? '';
        $tag = 'tk'.str_replace('-', '', $slug);

        $anchor = match (true) {
            $anchor === 'props' => 'reference',
            str_starts_with($anchor, $tag) => rtrim($slug.'-'.Str::after($anchor, $tag), '-'),
            default => $anchor,
        };

        return (Showcase::isGuide($slug) ? '/docs/' : '/components/').$slug.($anchor !== '' ? '#'.$anchor : '');
    }
}
