<?php

use Livewire\Component;

new class extends Component {
    public int $volume = 30;

    public int $maxPrice = 250;

    public int $rating = 4;

    public array $levels = ['red' => 80, 'green' => 50, 'blue' => 30];

    public int $temperature = 21;
};

?>
<x-showcase.page slug="slider">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public int $volume = 30;"
    >
        <tk:slider
            wire:model.live="volume"
            label="Volume"
            min="0"
            max="100"
            step="10"
            show-value
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Volume: <strong class="text-zinc-900 dark:text-white">{{ $volume }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Colors, sizes and states"
        description="`color` fills the track and `size` scales it; `disabled` and `readonly` lock the thumb."
        preview-class="grid gap-4 max-w-md"
        php="public array $levels = ['red' => 80, 'green' => 50, 'blue' => 30];"
    >
        <tk:slider wire:model="levels.red" label="Red" color="red" size="sm" />
        <tk:slider wire:model="levels.green" label="Green" color="green" />
        <tk:slider wire:model="levels.blue" label="Blue" color="blue" size="lg" />
        <tk:slider wire:model="levels.blue" label="Locked" readonly show-value />
        <tk:slider name="disabled_level" label="Disabled" disabled />
    </x-showcase.example>

    <x-showcase.example
        title="Price filter"
        description="A slider driving a filter: the label shows the limit with `show-value`, and the summary below follows the bound property."
        preview-class="grid gap-4 max-w-md"
        php="public int $maxPrice = 250;"
    >
        <tk:slider wire:model.live="maxPrice" label="Max price" min="0" max="1000" step="50" show-value :ticks="[0, 250, 500, 750, 1000]" icon="mdi:currency-usd" />
        <span class="text-sm text-zinc-500">Showing products up to <strong class="text-zinc-900 dark:text-white">${{ number_format($maxPrice) }}</strong></span>
    </x-showcase.example>

    <x-showcase.example
        title="Ticks written by hand"
        description="`tk:slider.tick` tags in the slot take a `value` and any content, here icons for a rating."
        preview-class="grid gap-4 max-w-md"
        php="public int $rating = 4;"
    >
        <tk:slider wire:model.live="rating" label="Rating" min="1" max="5" step="1" show-value color="amber">
            @foreach (range(1, 5) as $stars)
                <tk:slider.tick :value="$stars">
                    <tk:icon name="mdi:star" class="size-4 text-amber-400" />
                </tk:slider.tick>
            @endforeach
        </tk:slider>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the box; prefixed attributes reach the value (`value:`), the row of ticks (`ticks:`) and each tick (`tick:`)."
        preview-class="grid gap-4 max-w-md"
        php="public int $temperature = 21;"
    >
        <tk:slider wire:model="temperature" label="Temperature (°C)" min="10" max="30" show-value color="orange" value:class="font-semibold text-orange-500" ticks:class="px-1" tick:class="text-xs" :ticks="[10, 15, 20, 25, 30]" />
    </x-showcase.example>
</x-showcase.page>
