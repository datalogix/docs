<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Searches the text of a product's docs, a section (`##` or `###`) at a time, so a result opens where
 * the words are. The sections are read from the Markdown files of the menu and cached by their version.
 */
class DocSearch
{
    public const MAX_LENGTH = 100;

    protected const LIMIT = 12;

    /**
     * Sections of the same page, so one page doesn't take every result.
     */
    protected const PER_PAGE = 3;

    /**
     * The sections holding every word of the query, the closest first: the words in the page's title,
     * then in the section's heading, then in its text; the menu's order among equals.
     *
     * @return Collection<int, array{href: string, page: string, heading: string, excerpt: string}>
     */
    public static function results(string $product, string $query): Collection
    {
        $query = Str::lower(Str::squish(Str::limit($query, self::MAX_LENGTH, '')));

        if ($query === '') {
            return collect();
        }

        $words = array_values(array_unique(explode(' ', $query)));
        $pages = [];

        return collect(static::sections($product))
            ->map(fn (array $section) => [...$section, 'score' => static::score($section, $query, $words)])
            ->filter(fn (array $section) => $section['score'] > 0)
            ->sortByDesc('score')
            ->filter(function (array $section) use (&$pages) {
                return ($pages[$section['page']] = ($pages[$section['page']] ?? 0) + 1) <= self::PER_PAGE;
            })
            ->take(self::LIMIT)
            ->map(fn (array $section) => [
                'href' => $section['href'],
                'page' => $section['page'],
                'heading' => $section['heading'],
                'excerpt' => static::excerpt($section['text'], $query, $words),
            ])
            ->values();
    }

    /**
     * @param  array{page: string, heading: string, text: string}  $section
     * @param  array<int, string>  $words
     */
    protected static function score(array $section, string $query, array $words): int
    {
        $page = Str::lower($section['page']);
        $heading = Str::lower($section['heading']);
        $text = Str::lower($section['text']);

        // The page's title counts for its first section; the others need a word of their own.
        if (! Str::containsAll($page.' '.$heading.' '.$text, $words) || ($heading !== '' && ! Str::contains($heading.' '.$text, $words))) {
            return 0;
        }

        return match (true) {
            $heading === '' && $page === $query => 7,
            $heading === '' && str_starts_with($page, $query) => 6,
            $heading === '' && Str::containsAll($page, $words) => 5,
            $heading === $query => 4,
            $heading !== '' && Str::contains($heading, $words) && Str::containsAll($page.' '.$heading, $words) => 3,
            str_contains($text, $query) => 2,
            default => 1,
        };
    }

    /**
     * The text around the first match.
     *
     * @param  array<int, string>  $words
     */
    protected static function excerpt(string $text, string $query, array $words): string
    {
        $found = collect([$query, ...$words])->first(fn (string $word) => mb_stripos($text, $word) !== false);

        return $found === null ? Str::limit($text, 120) : (string) Str::excerpt($text, $found, ['radius' => 55]);
    }

    /**
     * Every section of the docs in the menu: its page, heading (empty for the text before the first
     * one), address and text.
     *
     * @return array<int, array{href: string, page: string, heading: string, text: string}>
     */
    public static function sections(string $product): array
    {
        $site = Products::site($product);
        $pages = collect($site->menu())
            ->flatten(1)
            ->pluck('href', 'label')
            ->filter(fn (string $href) => ProductDocs::exists($product, basename($href)));

        $version = md5(filemtime(__FILE__).$pages->map(fn (string $href, string $label) => $label.$href.File::lastModified(ProductDocs::path($product, basename($href))))->implode('|'));

        return Markdown::remember('doc-search:'.Products::base($product).$product, $version, fn () => $pages
            ->flatMap(fn (string $href, string $label) => static::read($site, $href, $label, File::get(ProductDocs::path($product, basename($href)))))
            ->all());
    }

    /**
     * @return array<int, array{href: string, page: string, heading: string, text: string}>
     */
    protected static function read(Site $site, string $href, string $page, string $markdown): array
    {
        $sections = [['href' => $href, 'page' => $page, 'heading' => '', 'text' => '']];
        $parent = '';
        $fenced = false;

        foreach (preg_split('/\R/', $markdown) as $line) {
            if (str_starts_with($line, '```')) {
                $fenced = ! $fenced;

                continue;
            }

            if (! $fenced && preg_match('/^(#{1,3}) (.+)$/', $line, $match)) {
                if ($match[1] === '#') {
                    continue;
                }

                $heading = static::plain($match[2]);
                $parent = $match[1] === '##' ? $heading : $parent;
                $previous = $sections[array_key_last($sections)];
                $anchor = $site->anchor($href, $parent, $heading, $previous['heading'] === $parent && trim($previous['text']) === '');
                $sections[] = ['href' => $href.($anchor === '' ? '' : '#'.$anchor), 'page' => $page, 'heading' => $heading, 'text' => ''];

                continue;
            }

            $sections[array_key_last($sections)]['text'] .= ' '.($fenced ? $line : static::plain($line));
        }

        return collect($sections)
            ->map(fn (array $section) => [...$section, 'text' => Str::squish($section['text'])])
            // Links to other pages, which the search finds by themselves.
            ->reject(fn (array $section) => $section['heading'] === 'Related')
            ->values()
            ->all();
    }

    /**
     * A line of Markdown without its marks.
     */
    protected static function plain(string $line): string
    {
        return trim(preg_replace(
            ['/\[([^\]]+)\]\([^)]*\)/', '/^\s*\|?[\s:|-]+\|?\s*$/', '/\\\\\|/', '/`|\*\*|^\s*(?:[-*>]|\d+\.) |(?<!\|)\|(?!\|)/'],
            ['$1', '', '/', ' '],
            $line,
        ));
    }
}
