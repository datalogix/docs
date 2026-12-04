<?php

use Livewire\Component;

new class extends Component {
    public array $sections = [
        ['id' => 1, 'title' => 'Invoices', 'size' => 'xs'],
        ['id' => 2, 'title' => 'Reports', 'size' => 'full'],
    ];

    public string $boxed = 'md';
};

?>
<x-showcase.page slug="container">
    <x-showcase.example title="Sizes" description="`size` caps the width, from `xs` (`max-w-xl`) to `3xl`; `full` keeps only the padding. Wider sizes look the same here because the preview is narrower than them." preview-class="grid gap-4">
        @foreach (['xs', 'full'] as $size)
            <tk:container :$size class="rounded-lg border border-dashed border-zinc-300 py-3 dark:border-white/20">
                <tk:text size="sm" :label="$size" />
            </tk:container>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Width and padding classes" description="A `max-w-*` class wins over the width from `size`, and padding classes replace the default ones of the same breakpoint, so pass both `px-*` and `lg:px-*`." preview-class="grid gap-4">
        <tk:container size="lg" class="max-w-md rounded-lg border border-dashed border-zinc-300 px-0 py-3 lg:px-0 dark:border-white/20">
            <tk:text size="sm" label="max-w-md, no side padding" />
        </tk:container>
        <tk:container class="max-w-md rounded-lg border border-dashed border-zinc-300 px-8 py-3 lg:px-8 dark:border-white/20">
            <tk:text size="sm" label="max-w-md, px-8 at every width" />
        </tk:container>
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4"
        php="public array $sections = [
    ['id' => 1, 'title' => 'Invoices', 'size' => 'xs'],
    ['id' => 2, 'title' => 'Reports', 'size' => 'full'],
];"
    >
        @foreach ($sections as $section)
            <tk:container
                :size="$section['size']"
                wire:key="section-{{ $section['id'] }}"
            >
                <h2>{{ $section['title'] }}</h2>
            </tk:container>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Optional container"
        preview-class="grid gap-4"
        php="public string $boxed = 'md';"
    >
        {{-- demo --}}
        <tk:radio.group wire:model.live="boxed" label="Container" :options="['' => 'None', 'md' => 'md', 'full' => 'full']" class="flex gap-4" />

        <div class="rounded-lg border border-zinc-200 dark:border-white/10">
        {{-- /demo --}}
        <tk:container.wrapper
            :container="$boxed"
            class="py-4"
        >
            <p>Content</p>
        </tk:container.wrapper>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Around the main area"
        description="A `tk:main` inside a container drops its own horizontal padding, so the two do not add up."
        preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10"
    >
        <tk:container size="xs">
            <tk:main id="container-main">
                <tk:heading level="3" label="Account" />
                <tk:text label="The text lines up with the container padding." />
            </tk:main>
        </tk:container>
    </x-showcase.example>
</x-showcase.page>
