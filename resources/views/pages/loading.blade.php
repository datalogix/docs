<?php

use Livewire\Component;

new class extends Component {
    public ?string $syncedAt = null;

    public function sync(): void
    {
        usleep(1500000);

        $this->syncedAt = now()->format('H:i:s');
    }
};

?>
<x-showcase.page slug="loading">
    <x-showcase.example
        title="While Livewire works"
        php="public ?string $syncedAt = null;

public function sync(): void
{
    // ...
    $this->syncedAt = now()->format('H:i:s');
}"
    >
        <div class="flex items-center gap-2">
            <tk:button
                wire:click="sync"
                label="Sync now"
                :loading="false"
            />
            <tk:loading
                wire:loading
                wire:target="sync"
                label="Syncing"
                size="sm"
            />
        </div>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last sync: <strong class="text-zinc-900 dark:text-white">{{ $syncedAt ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="All variants" description="`variant` picks the animation: the default arc, `dots`, `bar`, `ring`, `ball` or `infinity`." preview-class="flex flex-wrap items-center gap-8">
        <tk:loading />
        @foreach (['dots', 'bar', 'ring', 'ball', 'infinity'] as $variant)
            <tk:loading :$variant />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the width and height, from `xs` to `3xl`." preview-class="flex flex-wrap items-end gap-6">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:loading :$size />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Colors" description="The spinner is drawn with the text color, so a text color class on the tag, or on a parent, changes it." preview-class="flex flex-wrap items-center gap-6">
        <tk:loading variant="dots" class="text-green-600" />
        <tk:loading variant="bar" class="text-amber-500" />
        <span class="text-red-500"><tk:loading /></span>
    </x-showcase.example>

    <x-showcase.example title="Next to text" description='When the text already says what is happening, `:announce="false"` makes the spinner a plain image instead of a live region.' preview-class="flex flex-wrap items-center gap-2 text-sm text-zinc-500">
        <tk:loading size="sm" :announce="false" />
        <span>Importing 1,240 customers…</span>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<span>`: a size class changes its size and a text color class its color." :center="true">
        <tk:loading class="size-10 text-zinc-400" />
    </x-showcase.example>
</x-showcase.page>
