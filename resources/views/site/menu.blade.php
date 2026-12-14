{{--
    The links of the docs menu, kept as HTML by App\Support\SiteMenu, which marks the current page afterwards:
    nothing here may depend on the page. The fixed id keeps the nav from taking a generated one, which counts
    the navs of the page. persist is off because the sidebar around it is already persisted.
--}}
<tk:nav id="docs-nav" list size="sm" label="Docs" :persist="false" class="px-4 py-6 lg:px-0 lg:pe-2 lg:py-8">
    @foreach ($menu as $group => $pages)
        <tk:nav.group :label="$group" class="mb-6" heading:class="text-xs font-semibold text-zinc-950 dark:text-white">
            @foreach ($pages as $page)
                <tk:nav.item :href="$page['href']" :current="false" :navigate="false" wire:navigate.hover>{{ $page['label'] }}</tk:nav.item>
            @endforeach
        </tk:nav.group>
    @endforeach
</tk:nav>
