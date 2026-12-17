{{--
    The site frame: the top bar (brand, package switcher, links, search, GitHub, theme) and the footer.
    `docs` adds the button that opens the docs menu on small screens. `product` (a key of
    config/products.php) defaults to the package of the page (Products::current()), whose links, menu and title
    come from its Site (App\Support\Site); no package is the page listing them all.
--}}
@props(['title' => null, 'description' => null, 'docs' => false, 'product' => null])

@php
    $product ??= \App\Support\Products::current();
    $item = $product ? \App\Support\Products::get($product) : null;
    $site = \App\Support\Products::site($product);
    $brand = $item['name'] ?? 'Datalogix';
    $tagline = $item['description'] ?? 'Documentation of the Datalogix packages for Laravel.';
    $base = $product ? \App\Support\Products::base($product) : '';
    // Always on its own domain, wherever the page is read.
    $address = $product ? \App\Support\Products::publicUrl($product).(Str::chopStart(request()->getPathInfo(), $base) ?: '/') : null;
    $github = 'https://github.com/'.($item['repository'] ?? 'datalogix');
    $home = $site?->home() ?? '/';
    $links = $site?->links() ?? [];
    // Whether a link is to this site (navigated in place, active by its path), not to another package's.
    $own = fn (string $href) => $base === '' ? str_starts_with($href, '/') && ! str_starts_with($href, '//') : $href === $base || str_starts_with($href, $base.'/');
    $menu = $site?->menu() ?? [];
    $packages = \App\Support\Products::packages();
    // A plugin's page checks its parent in the switcher, where plugins are not listed.
    $selected = $item['parent'] ?? $product;
    $hub = $product ? \App\Support\Products::listUrl() : null;
    $fullTitle = $title ? $title.' · '.$brand : ($site?->title() ?? $brand);
@endphp

<tk:html
    :title="$fullTitle"
    :meta="[
        'title' => $fullTitle,
        'description' => $description ?: $tagline,
        'site-name' => $brand,
        'canonical' => $address ?? true,
        'url' => $address,
    ]"
    :google-fonts="['families' => ['Inter:wght@400;500;600;700', 'JetBrains+Mono:wght@400;500'], 'display' => 'swap']"
    :favicon="$site?->favicon() ?? \App\Support\Site::iconFavicon('mdi:package-variant-closed')"
    theme-color="#18181b"
>
    <x-slot:head>
        {{-- The site uses no Google: the cookie choice a tk:cookie-banner example stored is dropped on every page, so its banners show again. --}}
        <script>
            (() => {
                const clear = () => {
                    try {
                        localStorage.removeItem('tallkit.consent')
                    } catch {}
                }

                clear()
                document.addEventListener('livewire:navigating', clear)
            })()
        </script>
    </x-slot:head>

    <div class="flex min-h-dvh flex-col bg-white text-zinc-700 antialiased dark:bg-zinc-950 dark:text-zinc-300">
        <header class="sticky top-0 z-40 border-b border-zinc-950/5 bg-white/85 backdrop-blur-lg dark:border-white/10 dark:bg-zinc-950/80">
            <div class="mx-auto flex h-16 max-w-[90rem] items-center gap-3 px-4 sm:gap-6 sm:px-6 lg:px-8">
                @if ($docs)
                    <tk:sidebar.toggle name="docs" class="-ms-2 lg:hidden" aria-label="Open menu" />
                @endif

                <a href="{{ $home }}" wire:navigate.hover class="flex items-center gap-2.5 font-semibold text-zinc-950 dark:text-white">
                    <x-site.logo :$product class="size-8" />
                    <span class="text-[15px] tracking-tight">{{ $brand }}</span>
                </a>

                <tk:dropdown data-site-packages class="-ms-2 sm:-ms-4">
                    <tk:dropdown.button variant="ghost" size="sm" :aria-label="'Packages: '.$brand" tooltip="Packages" />

                    <tk:menu>
                        @foreach ($packages as $key => $package)
                            <tk:menu.item :href="\App\Support\Products::domainUrl($key)" :icon="$key === $selected ? 'mdi:check' : null">{{ $package['name'] }}</tk:menu.item>
                        @endforeach

                        @if ($hub)
                            <tk:menu.separator />
                            <tk:menu.item :href="$hub" icon="mdi:view-grid-outline">All packages</tk:menu.item>
                        @endif
                    </tk:menu>
                </tk:dropdown>

                <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Main">
                    @foreach ($links as $label => $href)
                        @php
                            $path = Str::chopStart($href, $base);
                            $active = $own($href) && request()->is(ltrim($base.(Str::beforeLast($path, '/') ?: $path), '/').'*');
                        @endphp
                        <a
                            href="{{ $href }}"
                            @if ($own($href)) wire:navigate.hover @endif
                            @class([
                                'rounded-md px-3 py-1.5 transition',
                                'text-zinc-950 dark:text-white' => $active,
                                'text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white' => ! $active,
                            ])
                        >{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="ms-auto flex items-center gap-2">
                    @if ($menu)
                        <livewire:site-search />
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
                            <a href="{{ $href }}" @if ($own($href)) wire:navigate.hover @endif class="hover:text-zinc-950 dark:hover:text-white">{{ $label }}</a>
                        @endforeach
                        <a href="{{ $github }}" class="hover:text-zinc-950 dark:hover:text-white">GitHub</a>
                    </div>
                </div>
            </footer>
        @endunless
    </div>
</tk:html>
