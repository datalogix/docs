<?php

use Livewire\Component;

new class extends Component {
    public ?int $score = null;

    public ?int $love = null;

    public function with(): array
    {
        return ['product' => (object) ['name' => 'Wireless headphones', 'rating' => 4.5]];
    }
};

?>
<x-showcase.page slug="rating">
    <x-showcase.example
        title="Usage"
        php="public ?int $score = null;"
        preview-class="grid gap-4"
    >
        <tk:rating
            wire:model.live="score"
            label="Your rating"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Score: <strong class="text-zinc-900 dark:text-white">{{ $score ?? 'null' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Showing a rating"
        php="public function with(): array
{
    return ['product' => (object) ['name' => 'Wireless headphones', 'rating' => 4.5]];
}"
        preview-class="grid gap-3"
    >
        <tk:rating
            :value="$product->rating"
            readonly
            size="sm"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Clearable, with other icons"
        php="public ?int $love = null;"
        preview-class="grid gap-4"
    >
        <tk:rating
            wire:model="love"
            max="3"
            clearable
            icon="mdi:heart"
            icon-half="mdi:heart-half-full"
            icon-empty="mdi:heart-outline"
            color="red"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Love: <strong class="text-zinc-900 dark:text-white" x-text="$wire.love ?? 'null'">{{ $love ?? 'null' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the stars, which take the size above the one given." preview-class="grid gap-3">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:rating :$size value="3" readonly />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`star:` reaches each star's label." preview-class="grid gap-4">
        <tk:rating name="spaced" label="Spaced" star:class="p-1" value="2" />
    </x-showcase.example>
</x-showcase.page>
