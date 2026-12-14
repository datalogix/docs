@php
    $components = \App\Packages\Tallkit\Showcase::components();
    $letters = $components->groupBy(fn ($page) => Str::upper(Str::substr($page['label'], 0, 1)));
@endphp

<x-site.docs title="Components">
    <div x-data="{ q: '', category: '' }" class="grid gap-10">
        <header class="grid gap-4">
            <p class="text-sm font-medium text-sky-600 dark:text-sky-400">{{ $components->count() }} components</p>
            <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 dark:text-white">Components</h1>
            <p class="site-lead max-w-2xl">
                Every TALLKit component, from A to Z. Each page has live examples with the code to copy and the full reference of props, slots and events.
            </p>
        </header>

        <div class="grid gap-4">
            <div class="max-w-md">
                <tk:input x-model="q" :label="false" icon="mdi:magnify" placeholder="Filter components" aria-label="Filter components" clearable />
            </div>

            <div class="flex flex-wrap gap-2" role="group" aria-label="Category">
                @foreach (['' => 'All', ...array_combine(\App\Packages\Tallkit\Showcase::categories(), \App\Packages\Tallkit\Showcase::categories())] as $value => $label)
                    <button
                        type="button"
                        x-on:click="category = @js($value)"
                        x-bind:aria-pressed="category === @js($value)"
                        class="rounded-full px-3 py-1 text-sm font-medium ring-1 transition"
                        x-bind:class="category === @js($value)
                            ? 'bg-zinc-950 text-white ring-zinc-950 dark:bg-white dark:text-zinc-950 dark:ring-white'
                            : 'text-zinc-600 ring-zinc-950/10 hover:ring-zinc-950/25 dark:text-zinc-400 dark:ring-white/10 dark:hover:ring-white/25'"
                    >{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="grid gap-10">
            @foreach ($letters as $letter => $pages)
                <section
                    class="grid gap-3 sm:grid-cols-[3rem_minmax(0,1fr)]"
                    x-show="@js($pages->map(fn ($p) => ['text' => Str::lower($p['label'].' '.$p['slug'].' '.$p['description']), 'category' => $p['category']])->all()).some((p) => (! q || p.text.includes(q.toLowerCase())) && (! category || p.category === category))"
                >
                    <h2 id="{{ Str::lower($letter) }}" data-toc-skip class="text-2xl font-semibold text-zinc-300 dark:text-zinc-700">{{ $letter }}</h2>

                    <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($pages as $page)
                            <a
                                href="{{ $page['href'] }}"
                                wire:navigate.hover
                                x-show="(! q || @js(Str::lower($page['label'].' '.$page['slug'].' '.$page['description'])).includes(q.toLowerCase())) && (! category || category === @js($page['category']))"
                                class="group grid content-start gap-1.5 rounded-xl p-4 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/25 hover:shadow-sm dark:ring-white/10 dark:hover:ring-white/25"
                            >
                                <span class="flex items-center justify-between gap-2 font-medium text-zinc-950 dark:text-white">
                                    {{ $page['label'] }}
                                    <span class="text-xs font-normal text-zinc-400">{{ $page['category'] }}</span>
                                </span>
                                <span class="line-clamp-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $page['description'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-site.docs>
