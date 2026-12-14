{{--
    The docs frame: the menu on the left, the page in the middle with links to its doc on GitHub and to
    the previous and next pages, and the "On this page" index on the right. `product` (a key of
    config/products.php) is the page's by default (Products::current()); its menu comes from its Site.
--}}
@props(['title' => null, 'description' => null, 'product' => null])

@php
    $product ??= \App\Support\Products::current();
    $menu = \App\Support\Products::site($product)->menu();
    [$previous, $next] = \App\Support\ProductDocs::siblings($product, '/'.request()->path());
    $edit = \App\Support\ProductDocs::editUrl($product, basename(request()->path()));
@endphp

<x-site.shell :$title :$description :$product docs>
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-10 lg:px-8 xl:grid-cols-[15rem_minmax(0,1fr)_13rem]">
        {{-- persist keeps the menu and its scroll across wire:navigate; it starts on the current page's link and closes as a drawer when a link is followed. One per package: on a host no package claims, wire:navigate also goes from one to another. --}}
        <tk:sidebar
            name="docs"
            :persist="'sidebar-docs-'.$product"
            sticky
            stashable
            variant="ghost"
            aria-label="Documentation"
            class="w-72 p-0 [scrollbar-width:thin] lg:w-auto"
        >
            <div class="flex items-center justify-between border-b border-zinc-950/5 px-4 py-3 lg:hidden dark:border-white/10">
                <span class="flex items-center gap-2 font-semibold text-zinc-950 dark:text-white"><x-site.logo :$product class="size-6" /> {{ \App\Support\Products::get($product)['name'] }}</span>
                <tk:sidebar.toggle name="docs" icon="mdi:close" aria-label="Close menu" />
            </div>

            <tk:nav list size="sm" label="Docs" class="px-4 py-6 lg:px-0 lg:pe-2 lg:py-8">
                @foreach ($menu as $group => $pages)
                    <tk:nav.group :label="$group" class="mb-6" heading:class="text-xs font-semibold text-zinc-950 dark:text-white">
                        @foreach ($pages as $page)
                            <tk:nav.item :href="$page['href']">{{ $page['label'] }}</tk:nav.item>
                        @endforeach
                    </tk:nav.group>
                @endforeach
            </tk:nav>
        </tk:sidebar>

        <main id="main-content" data-docs-content class="min-w-0 py-10 lg:py-12">
            {{ $slot }}

            @if ($edit)
                <p class="mt-16 text-sm">
                    <a href="{{ $edit }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-zinc-500 transition hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">
                        <tk:icon name="mdi:pencil-outline" class="size-4" />
                        Edit this page on GitHub
                    </a>
                </p>
            @endif

            @if ($previous || $next)
                <nav class="{{ $edit ? 'mt-6' : 'mt-20' }} grid gap-4 border-t border-zinc-950/5 pt-8 sm:grid-cols-2 dark:border-white/10" aria-label="Pagination">
                    @if ($previous)
                        <a href="{{ $previous['href'] }}" wire:navigate class="group grid gap-1 rounded-xl p-4 ring-1 ring-zinc-950/5 transition hover:ring-zinc-950/15 dark:ring-white/10 dark:hover:ring-white/20">
                            <span class="text-xs text-zinc-500">Previous</span>
                            <span class="flex items-center gap-1 font-medium text-zinc-950 dark:text-white">
                                <tk:icon name="mdi:arrow-left" class="size-4 transition group-hover:-translate-x-0.5 rtl:rotate-180" />
                                {{ $previous['label'] }}
                            </span>
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if ($next)
                        <a href="{{ $next['href'] }}" wire:navigate class="group grid justify-items-end gap-1 rounded-xl p-4 text-end ring-1 ring-zinc-950/5 transition hover:ring-zinc-950/15 dark:ring-white/10 dark:hover:ring-white/20">
                            <span class="text-xs text-zinc-500">Next</span>
                            <span class="flex items-center gap-1 font-medium text-zinc-950 dark:text-white">
                                {{ $next['label'] }}
                                <tk:icon name="mdi:arrow-right" class="size-4 transition group-hover:translate-x-0.5 rtl:rotate-180" />
                            </span>
                        </a>
                    @endif
                </nav>
            @endif
        </main>

        <aside class="hidden xl:block">
            <tk:toc
                target="[data-docs-content]"
                size="sm"
                class="sticky top-16 max-h-[calc(100dvh-4rem)] overflow-y-auto py-12"
                heading:class="text-xs font-semibold text-zinc-950 dark:text-white"
            />
        </aside>
    </div>
</x-site.shell>
