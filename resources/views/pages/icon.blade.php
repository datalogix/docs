<?php

use Livewire\Component;

new class extends Component {
    public bool $favorite = false;
};

?>
<x-showcase.page slug="icon">

    <x-showcase.example title="Icon alias" description="`icon` is an alias of `name`.">
        <tk:icon icon="lucide:house" size="lg" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the width and height, from `xs` to `3xl`.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:icon name="mdi:star" :$size />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Colors" description="Classes go to the `<svg>`, so text color utilities apply directly.">
        <tk:icon name="mdi:check-circle" size="lg" class="text-green-500" />
        <tk:icon name="mdi:alert" size="lg" class="text-amber-500" />
        <tk:icon name="mdi:close-circle" size="lg" class="text-red-500" />
        <tk:icon name="mdi:information" size="lg" class="text-sky-500" />
    </x-showcase.example>

    <x-showcase.example title="Label and tooltip" description="With both `aria-label` and `tooltip`, the label names the icon and the tooltip describes it.">
        <tk:icon name="mdi:lock" aria-label="Private" tooltip="Only you can see this" />
    </x-showcase.example>

    <x-showcase.example
        title="Livewire state"
        description="The icon name can come from component state, here toggled by a button."
        php="public bool $favorite = false;"
    >
        <tk:icon :name="$favorite ? 'mdi:heart' : 'mdi:heart-outline'" size="xl" class="text-pink-500" />
        <tk:button size="sm" wire:click="$toggle('favorite')">{{ $favorite ? 'Unfavorite' : 'Favorite' }}</tk:button>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Tooltip options take the `tooltip:` prefix, such as `tooltip:position`.">
        <tk:icon name="mdi:information" tooltip="More details" tooltip:position="right" class="size-5 text-blue-500" />
    </x-showcase.example>
</x-showcase.page>
