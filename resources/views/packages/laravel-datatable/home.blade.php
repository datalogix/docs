{{--
    Laravel Datatable's home: what the package does, a table running on the sample posts ($table, rendered
    by routes/packages/laravel-datatable.php before the page, null when the package isn't installed here)
    with its code ($code), and a card per subject linking to its guide.
--}}
@php
    $site = \App\Support\Products::site('laravel-datatable');
    $features = [
        ['mdi:table-column', 'Columns of every kind', 'Text, numbers, dates, badges, icons, avatars, images, files, ratings, progress, JSON and code: 18 types.', '/docs/column-types'],
        ['mdi:magnify', 'Search and filters', 'Search on columns or through relations, filters chosen by column type, Laravel Scout when you have it.', '/docs/filters'],
        ['mdi:gesture-tap-button', 'Row and bulk actions', 'Routes, URLs or component methods, with confirmation, permissions and a selection that spans pages.', '/docs/actions'],
        ['mdi:pencil-outline', 'Editable cells', 'Switches, selects, inputs and stars that save from the table, validated and authorized per row.', '/docs/editable-cells'],
        ['mdi:file-export-outline', 'Export and import', 'CSV and XLSX both ways, with column mapping, upserts, an error report and queued jobs for big files.', '/docs/export'],
        ['mdi:view-column-outline', 'Columns users arrange', 'Hide, reorder, resize and pin columns; each table remembers the choice in the browser.', '/docs/arranging-columns'],
        ['mdi:link-variant', 'State in the URL', 'Sorts, page, search and filters in the query string and the session: a table is a link you can share.', '/docs/state'],
        ['mdi:chevron-down-box-outline', 'Rows that open', 'Details loaded on demand below a row, clickable rows and attributes per row.', '/docs/rows'],
        ['mdi:sigma', 'Summaries', 'Sums, averages, counts, minimums and maximums under a column, over every row the search and filters leave.', '/docs/columns#summaries'],
    ];
@endphp

<x-site.shell :$product title="Server-driven data tables for Laravel and Livewire">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 h-[36rem] bg-[radial-gradient(60%_50%_at_50%_0%,--theme(--color-sky-200/60%),transparent)] dark:bg-[radial-gradient(60%_50%_at_50%_0%,--theme(--color-sky-500/15%),transparent)]"></div>

        <div class="mx-auto grid max-w-5xl justify-items-center gap-8 px-4 pt-20 pb-16 text-center sm:px-6 sm:pt-28 lg:px-8">
            <a href="{{ $site->href('/docs/introduction') }}" wire:navigate.hover class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-sm text-zinc-600 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/20 dark:bg-white/5 dark:text-zinc-300 dark:ring-white/10">
                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                For Laravel 12 and 13, Livewire 4 and TALLKit
                <tk:icon name="mdi:arrow-right" class="size-4" />
            </a>

            <h1 class="max-w-4xl text-5xl font-semibold tracking-tight text-balance text-zinc-950 sm:text-6xl dark:text-white">
                Data tables that <span class="bg-gradient-to-r from-sky-500 to-indigo-500 bg-clip-text text-transparent">run on the server</span>
            </h1>

            <p class="max-w-2xl text-lg leading-8 text-pretty text-zinc-600 dark:text-zinc-400">
                Describe a table in one method of your Livewire component: columns, search, filters, sorting, pagination, actions, export and import. The query stays in Eloquent, and no JavaScript is yours to write.
            </p>

            <div class="flex flex-wrap justify-center gap-3">
                <tk:button :href="$site->href('/docs/introduction')" variant="inverse" size="lg" icon-trailing="mdi:arrow-right">Get started</tk:button>
                <tk:button :href="$site->href('/docs/column-types')" variant="outline" size="lg">Column types</tk:button>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white py-2 ps-4 pe-2 font-mono text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-950/10 dark:bg-zinc-900 dark:text-zinc-300 dark:shadow-lg dark:ring-white/10">
                <span class="select-none text-zinc-400 dark:text-zinc-500">$</span>
                <span id="install-command">composer require datalogix/laravel-datatable</span>
                <tk:copyable target="install-command" size="sm" class="text-zinc-400 hover:text-zinc-950 dark:hover:text-white" aria-label="Copy the install command" />
            </div>
        </div>
    </section>

    {{-- Live table --}}
    @if ($table)
        <section class="mx-auto grid max-w-6xl gap-4 px-4 pb-24 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">A real table, on sample posts: search, filter by status, sort by a header, turn the pages.</p>

            <div data-live-example class="min-w-0">
                <x-site.example
                    :$code
                    preview-class="grid min-w-0 grid-cols-1 gap-3"
                    canvas-class="p-4 sm:p-6"
                    demo
                >
                    {!! $table !!}
                </x-site.example>
            </div>
        </section>
    @endif

    {{-- Features --}}
    <section class="border-y border-zinc-950/5 bg-zinc-50/60 dark:border-white/10 dark:bg-white/[0.02]">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-24 sm:px-6 lg:px-8">
            <div class="grid max-w-2xl gap-3">
                <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">What a table can do</h2>
                <p class="text-lg text-zinc-600 dark:text-zinc-400">Each part is one method on the builder, explained in its own guide.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as [$icon, $title, $text, $href])
                    <a href="{{ $site->href($href) }}" wire:navigate.hover class="grid content-start gap-3 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-950/5 transition hover:ring-zinc-950/15 dark:bg-zinc-900 dark:ring-white/10 dark:hover:ring-white/20">
                        <span class="grid size-10 place-items-center rounded-lg bg-sky-50 text-sky-600 ring-1 ring-sky-600/10 dark:bg-sky-400/10 dark:text-sky-400 dark:ring-sky-400/20">
                            <tk:icon :name="$icon" class="size-5" />
                        </span>
                        <h3 class="font-semibold text-zinc-950 dark:text-white">{{ $title }}</h3>
                        <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $text }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Call to action --}}
    <section class="px-4 py-24 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl justify-items-center gap-6 rounded-3xl bg-gradient-to-b from-zinc-50 to-sky-50/70 px-6 py-16 text-center ring-1 ring-zinc-950/5 dark:from-white/[0.04] dark:to-white/[0.02] dark:ring-white/10">
            <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 sm:text-4xl dark:text-white">Your first table in five minutes</h2>
            <p class="max-w-xl text-lg text-zinc-600 dark:text-zinc-400">Install the package, add the trait to a Livewire component and return a builder from one of its methods.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <tk:button :href="$site->href('/docs/first-table')" variant="inverse" size="lg">A first table</tk:button>
                <tk:button href="https://github.com/datalogix/laravel-datatable" external variant="outline" size="lg" icon="mdi:github">Star on GitHub</tk:button>
            </div>
        </div>
    </section>
</x-site.shell>
