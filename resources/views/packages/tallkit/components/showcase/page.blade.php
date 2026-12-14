{{--
    A component page: the title and intro, the examples (the first one is the demo), then
    the reference read from the TALLKit docs, one block per tag with its props, slots, events and
    prefixes, and the remaining sections (customization, accessibility, behavior notes, related).

    The examples are the Usage section of the doc, rendered live when they can be (see
    ComponentDocs::isLive), in a Livewire component of their own with a ```php live block
    (LiveExamples), and as code otherwise.

    <x-showcase.page slug="badge" />
--}}
@props(['slug'])

@php
    $docs = \App\Packages\Tallkit\ComponentDocs::get($slug);
    $title = $docs['title'] ?? Str::headline($slug);
    $tables = [
        'slots' => ['Slots', ['slot' => 'Slot', 'description' => 'Description']],
        'events' => ['Events', null],
        'prefixes' => ['Prefixes', null],
    ];
@endphp

<article class="max-w-4xl">
    <header class="grid gap-4">
        <p class="text-sm font-medium text-sky-600 dark:text-sky-400">{{ \App\Packages\Tallkit\Showcase::category($slug) }}</p>
        <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $title }}</h1>

        @if ($docs)
            <div class="site-lead">{!! $docs['intro'] !!}</div>
        @endif
    </header>

    <div class="mt-10 grid grid-cols-1 gap-16">
        @if ($docs['examples'] ?? [])
            @foreach ($docs['examples'] as $example)
                @php
                    // With a ```php live block the example runs in a Livewire component of its own (LiveExamples).
                    $liveComponent = \App\Packages\Tallkit\LiveExamples::component($example);
                    $html = ! $liveComponent && $example['live'] ? \App\Packages\Tallkit\ComponentDocs::render($example['blade']) : null;
                    // A layout's x-persist key is the same in every example: scoped here, wire:navigate doesn't carry one example's sidebar to another page.
                    $html = $html === null ? null : preg_replace('/\bx-persist="([^"]*)"/', 'x-persist="example-'.$slug.'-'.$loop->index.'-$1"', $html);
                @endphp

                <x-dynamic-component
                    component="site.example"
                    :title="$example['title']"
                    :id="\App\Packages\Tallkit\ComponentDocs::exampleId($example['title'])"
                    :description-html="$example['description']"
                    :source="base64_encode($example['blade'])"
                    :php="$example['php']"
                    :live="$html !== null || $liveComponent"
                    :preview-class="\App\Packages\Tallkit\ComponentDocs::previewClass($liveComponent ? \App\Packages\Tallkit\ComponentDocs::withoutDirectives($example['blade']) : (string) $html)"
                    :demo="$loop->first"
                >
                    @if ($liveComponent)
                        <livewire:dynamic-component :is="$liveComponent" :wire:key="'example-'.$slug.'-'.$loop->index" />
                    @else
                        {!! $html !!}
                    @endif
                </x-dynamic-component>
            @endforeach
        @endif
    </div>

    @if ($docs['reference'] ?? [])
        <section class="mt-20 grid grid-cols-1 gap-12">
            <div class="grid gap-3">
                <h2 id="reference" class="scroll-mt-24 text-2xl font-semibold tracking-tight text-zinc-950 dark:text-white">Reference</h2>

                @if ($docs['anatomy'])
                    <tk:code :code="$docs['anatomy']" :highlight="false" class="w-fit max-w-full" aria-label="Anatomy" />
                @endif
            </div>

            @foreach ($docs['reference'] as $group)
                <div class="grid grid-cols-1 gap-5">
                    <h3
                        id="{{ Str::slug(str_replace(['tk:', '.'], ['', '-'], $group['title'])) ?: 'props' }}"
                        data-toc-label="{{ $group['title'] ?: $title }}"
                        class="scroll-mt-24 font-mono text-base font-semibold text-zinc-950 dark:text-white"
                    >{{ $group['title'] ?: $title }}</h3>

                    @if ($group['props'])
                        <x-showcase.table :rows="$group['props']" />
                    @endif

                    @if ($group['note'])
                        <div class="site-prose site-note">{!! $group['note'] !!}</div>
                    @endif

                    @foreach ($tables as $key => [$label, $columns])
                        @if ($group[$key])
                            <div class="grid gap-3">
                                <h4 class="text-sm font-semibold text-zinc-950 dark:text-white">{{ $label }}</h4>
                                <x-showcase.table :rows="$group[$key]" :$columns />
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </section>
    @endif

    @foreach ($docs['sections'] ?? [] as $section)
        <section class="mt-16 grid grid-cols-1 gap-4">
            <h2 id="{{ $section['id'] }}" class="scroll-mt-24 text-2xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $section['title'] }}</h2>
            <div class="site-prose site-prose-nested">{!! $section['html'] !!}</div>
        </section>
    @endforeach

    @if ($docs['related'] ?? [])
        <section class="mt-16 grid gap-4">
            <h2 id="related" class="scroll-mt-24 text-2xl font-semibold tracking-tight text-zinc-950 dark:text-white">Related</h2>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($docs['related'] as $link)
                    <a href="{{ $link['href'] }}" wire:navigate.hover class="group grid gap-1 rounded-xl p-4 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/20 dark:ring-white/10 dark:hover:ring-white/20">
                        <span class="flex items-center justify-between font-medium text-zinc-950 dark:text-white">
                            {{ $link['label'] }}
                            <tk:icon name="mdi:arrow-right" class="size-4 text-zinc-400 transition group-hover:translate-x-0.5 rtl:rotate-180" />
                        </span>
                        <span class="site-inline text-sm">{!! $link['text'] !!}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
