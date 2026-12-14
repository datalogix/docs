{{--
    The site frame: the top bar (brand, package switcher, links, search, GitHub, theme) and the footer.
    `docs` adds the button that opens the docs menu on small screens. `product` (a key of
    config/products.php) defaults to the package of the request's host: TALLKit frames its showcase,
    another package its docs, and no package the page listing them all.
--}}
@props(['title' => null, 'description' => null, 'docs' => false, 'product' => null])

@php
    $product ??= \App\Support\Products::current();
    $item = $product ? \App\Support\Products::get($product) : null;
    $showcase = (bool) ($item['showcase'] ?? false);
    $brand = $item['name'] ?? 'Datalogix';
    $tagline = $item['description'] ?? 'Documentation of the Datalogix packages for Laravel.';
    $github = 'https://github.com/'.($item['repository'] ?? 'datalogix');
    $firstGuide = $item && ! $showcase ? (\App\Support\ProductDocs::firstHref($product) ?? '/') : '/';
    $home = $item && ! $showcase && ! ($item['home'] ?? false) ? $firstGuide : '/';
    $links = match (true) {
        $showcase => ['Docs' => '/docs/introduction', 'Components' => '/components'],
        $item !== null => ['Docs' => $firstGuide],
        default => [],
    };
    $menu = match (true) {
        $showcase => \App\Packages\Tallkit\Showcase::menu(),
        $item !== null => \App\Support\ProductDocs::menu($product),
        default => [],
    };
    $search = collect($menu)
        ->flatMap(fn ($pages, $group) => $pages->map(fn ($page) => [
            'label' => $page['label'],
            'href' => $page['href'],
            'icon' => ! $showcase || $group === 'Guides' ? 'mdi:book-open-page-variant-outline' : 'mdi:puzzle-outline',
        ]))
        ->values()
        ->all();
    $packages = \App\Support\Products::all();
    $hub = config('app.hub_url');
    $fullTitle = $title ? $title.' · '.$brand : ($showcase ? 'TALLKit · Blade components for the TALL stack' : $brand);
@endphp

<tk:html
    :title="$fullTitle"
    :meta="[
        'title' => $fullTitle,
        'description' => $description ?: $tagline,
        'site-name' => $brand,
    ]"
    :google-fonts="['families' => ['Inter:wght@400;500;600;700', 'JetBrains+Mono:wght@400;500'], 'display' => 'swap']"
    :scripts="['https://cdn.jsdelivr.net/npm/sortablejs']"
    favicon="/favicon.svg"
    theme-color="#18181b"
>
    <div class="flex min-h-dvh flex-col bg-white text-zinc-700 antialiased dark:bg-zinc-950 dark:text-zinc-300">
        <header class="sticky top-0 z-40 border-b border-zinc-950/5 bg-white/85 backdrop-blur-lg dark:border-white/10 dark:bg-zinc-950/80">
            <div class="mx-auto flex h-16 max-w-[90rem] items-center gap-3 px-4 sm:gap-6 sm:px-6 lg:px-8">
                @if ($docs)
                    <tk:sidebar.toggle name="docs" class="-ms-2 lg:hidden" aria-label="Open menu" />
                @endif

                <a href="{{ $home }}" wire:navigate class="flex items-center gap-2.5 font-semibold text-zinc-950 dark:text-white">
                    <x-site.logo :$product class="size-8" />
                    <span class="text-[15px] tracking-tight">{{ $brand }}</span>
                </a>

                <tk:dropdown data-site-packages class="-ms-2 sm:-ms-4">
                    <tk:dropdown.button variant="ghost" size="sm" :aria-label="'Packages: '.$brand" tooltip="Packages" />

                    <tk:menu>
                        @foreach ($packages as $key => $package)
                            <tk:menu.item :href="\App\Support\Products::url($key)" :icon="$key === $product ? 'mdi:check' : null">{{ $package['name'] }}</tk:menu.item>
                        @endforeach

                        @if ($hub)
                            <tk:menu.separator />
                            <tk:menu.item :href="$hub" icon="mdi:view-grid-outline">All packages</tk:menu.item>
                        @endif
                    </tk:menu>
                </tk:dropdown>

                <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Main">
                    @foreach ($links as $label => $href)
                        <a
                            href="{{ $href }}"
                            wire:navigate
                            @class([
                                'rounded-md px-3 py-1.5 transition',
                                'text-zinc-950 dark:text-white' => request()->is(ltrim(Str::beforeLast($href, '/') ?: $href, '/').'*'),
                                'text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white' => ! request()->is(ltrim(Str::beforeLast($href, '/') ?: $href, '/').'*'),
                            ])
                        >{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="ms-auto flex items-center gap-2">
                    @if ($search)
                    <div data-site-search class="site-search">
                        <tk:command.modal
                            shortcut="mod.k"
                            :items="$search"
                            :label="$showcase ? 'Components and guides' : 'Guides'"
                            placeholder="Search the docs"
                        >
                            <button
                                type="button"
                                class="flex h-9 w-9 items-center gap-2 rounded-lg text-sm text-zinc-500 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/20 sm:w-56 sm:px-3 dark:text-zinc-400 dark:ring-white/10 dark:hover:ring-white/20"
                            >
                                <tk:icon name="mdi:magnify" class="mx-auto size-4 sm:mx-0" />
                                <span class="hidden sm:inline">Search</span>
                                <tk:kbd size="xs" shortcut="mod.k" class="ms-auto hidden sm:inline-flex" />
                            </button>
                        </tk:command.modal>
                    </div>
                    @endif

                    <tk:button
                        :href="$github"
                        external
                        variant="ghost"
                        icon="mdi:github"
                        :aria-label="$brand.' on GitHub'"
                        tooltip="GitHub"
                    />

                    <tk:appearance.toggle variant="ghost" />
                </div>
            </div>
        </header>

        <div class="flex-1">
            {{ $slot }}
        </div>

        @unless ($docs)
            <footer class="border-t border-zinc-950/5 dark:border-white/10">
                <div class="mx-auto flex max-w-[90rem] flex-col gap-4 px-4 py-10 text-sm text-zinc-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 dark:text-zinc-400">
                    <p>© {{ date('Y') }} Datalogix. Released under the MIT License.</p>
                    <div class="flex gap-6">
                        @foreach ($links as $label => $href)
                            <a href="{{ $href }}" wire:navigate class="hover:text-zinc-950 dark:hover:text-white">{{ $label }}</a>
                        @endforeach
                        <a href="{{ $github }}" class="hover:text-zinc-950 dark:hover:text-white">GitHub</a>
                    </div>
                </div>
            </footer>
        @endunless
    </div>
</tk:html>
