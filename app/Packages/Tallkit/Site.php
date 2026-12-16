<?php

namespace App\Packages\Tallkit;

use App\Support\Site as BaseSite;

/**
 * TALLKit's site: besides the guides, a page per component (Showcase, ComponentDocs), with its own menu,
 * logo and live examples.
 */
class Site extends BaseSite
{
    public function folder(): string
    {
        return ComponentDocs::folder();
    }

    public function code(): array
    {
        return Showcase::CODE;
    }

    public function menu(): array
    {
        return Showcase::menu();
    }

    public function pages(): array
    {
        return [$this->href('/'), $this->href('/components')];
    }

    public function title(): string
    {
        return 'TALLKit · Blade components for the TALL stack';
    }

    public function links(): array
    {
        return ['Docs' => $this->href('/docs/introduction'), 'Components' => $this->href('/components')];
    }

    public function logo(): string
    {
        return 'showcase.logo';
    }

    public function favicon(): string
    {
        return '/favicon.svg';
    }

    public function searchLabel(): string
    {
        return 'Components and guides';
    }

    public function pageIcon(string $href): string
    {
        return $this->isComponent($href) ? 'mdi:puzzle-outline' : parent::pageIcon($href);
    }

    public function docUrl(string $slug, string $anchor = ''): string
    {
        return ComponentDocs::url($slug.'.md'.$anchor);
    }

    public function anchor(string $href, string $parent, string $heading, bool $first): string
    {
        return match (true) {
            ! $this->isComponent($href) => parent::anchor($href, $parent, $heading, $first),
            // With no text right under Usage, its first example is the demo at the top, without a heading.
            $parent === 'Usage' && $first => '',
            default => ComponentDocs::anchor($parent, $heading),
        };
    }

    public function runsBladeExamples(): bool
    {
        return true;
    }

    public function bladeExample(string $blade, string $php): array
    {
        return [
            'component' => LiveExamples::component(['blade' => $blade, 'php' => $php, 'component' => true]),
            // Laid out as on a component page: a whole page (a tk:layout) scrolls in a box of its own.
            'preview' => ComponentDocs::previewClass($blade),
        ];
    }

    protected function isComponent(string $href): bool
    {
        return str_starts_with($href, $this->href('/components/'));
    }
}
