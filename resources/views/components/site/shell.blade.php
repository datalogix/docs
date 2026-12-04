{{--
    The site frame: the top bar (brand, links, search, GitHub, theme) and the footer.
    `docs` adds the button that opens the docs menu on small screens.
--}}
@props(['title' => null, 'description' => null, 'docs' => false])

@php
    $menu = \App\Support\Showcase::menu();
    $search = collect($menu)
        ->flatMap(fn ($pages, $group) => $pages->map(fn ($page) => [
            'label' => $page['label'],
            'href' => $page['href'],
            'icon' => $group === 'Guides' ? 'mdi:book-open-page-variant-outline' : 'mdi:puzzle-outline',
        ]))
        ->values()
        ->all();
@endphp

<tk:html
    :title="$title ? $title.' · TALLKit' : 'TALLKit · Blade components for the TALL stack'"
    :meta="[
        'title' => $title ? $title.' · TALLKit' : 'TALLKit · Blade components for the TALL stack',
        'description' => $description ?: 'Blade components for the TALL stack: Tailwind CSS, Alpine.js, Laravel and Livewire.',
        'site-name' => 'TALLKit',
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

                <a href="/" wire:navigate class="flex items-center gap-2.5 font-semibold text-zinc-950 dark:text-white">
                    <x-site.logo class="size-8" />
                    <span class="text-[15px] tracking-tight">TALLKit</span>
                </a>

                <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Main">
                    @foreach (['Docs' => '/docs/introduction', 'Components' => '/components'] as $label => $href)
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
                    <div data-site-search class="site-search">
                        <tk:command.modal
                            shortcut="mod.k"
                            :items="$search"
                            label="Components and guides"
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

                    <tk:button
                        href="https://github.com/datalogix/tallkit"
                        external
                        variant="ghost"
                        icon="mdi:github"
                        aria-label="TALLKit on GitHub"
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
                        <a href="/docs/introduction" wire:navigate class="hover:text-zinc-950 dark:hover:text-white">Docs</a>
                        <a href="/components" wire:navigate class="hover:text-zinc-950 dark:hover:text-white">Components</a>
                        <a href="https://github.com/datalogix/tallkit" class="hover:text-zinc-950 dark:hover:text-white">GitHub</a>
                    </div>
                </div>
            </footer>
        @endunless
    </div>
</tk:html>
