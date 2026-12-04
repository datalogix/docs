<?php

use Livewire\Component;

new class extends Component {
    public ?string $brandColor = '#ff0000';

    public ?string $brand = 'rgb(99, 102, 241)';

    public array $brandColors = ['#6366f1', '#f43f5e', '#f59e0b'];

    public ?string $labelColor = null;

    public ?string $lastPicked = null;
};

?>
<x-showcase.page slug="color-picker">
    <x-showcase.example
        title="Binding to Livewire"
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $brandColor = '#ff0000';"
    >
        <tk:color-picker
            wire:model="brandColor"
            label="Brand color"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Color: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.brandColor)">{{ json_encode($brandColor) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Swatches from data"
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $brand = 'rgb(99, 102, 241)';

public array $brandColors = ['#6366f1', '#f43f5e', '#f59e0b'];"
    >
        <tk:color-picker
            wire:model="brand"
            :swatches="$brandColors"
            :clearable="false"
            format="rgb"
            label="Brand"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Brand: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.brand)">{{ json_encode($brand) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Underline preview" description="With `preview=&quot;underline&quot;` the button keeps its look, here with an icon, and shows the color as a bar along its bottom edge." :center="true">
        <tk:color-picker name="text_color" value="#10b981" trigger="button" preview="underline" icon="mdi:format-color-text" label="Text" />
    </x-showcase.example>

    <x-showcase.example title="Input buttons" description="`clearable` adds a clear button at the end of the input and `copyable` a copy button; `dropper` adds an eye dropper to the panel where the browser supports it." preview-class="grid gap-4 max-w-xs">
        <tk:color-picker name="highlight" label="Highlight" clearable copyable dropper />
    </x-showcase.example>

    <x-showcase.example title="Standalone button" description="`tk:color-picker.button` is the button and panel alone, for a toolbar. `x-model` binds it and `aria-label` names it with the color appended." :center="true">
        <div x-data="{ textColor: '#ef4444' }" class="flex items-center gap-3 rounded-lg border border-zinc-200 p-1.5 dark:border-white/10">
            <tk:color-picker.button x-model="textColor" aria-label="Text color" size="sm" />
            <span class="text-sm font-semibold" x-bind:style="{ color: textColor }">Sample text</span>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Picked event"
        description="`picked` fires on the tag with `{ value }` when the user picks, types or clears a color. `keep-open` keeps the panel open after a swatch is picked."
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $labelColor = null;

public ?string $lastPicked = null;"
    >
        <tk:color-picker wire:model="labelColor" label="Label color" keep-open x-on:picked="$wire.lastPicked = $event.detail.value ?? 'cleared'" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last picked: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastPicked ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sizes and states" description="`size` scales the field and the button; `disabled` blocks it and `readonly` shows the value without opening." preview-class="grid gap-4 max-w-xs">
        <tk:color-picker name="small_color" label="Small" size="sm" />
        <tk:color-picker name="large_color" label="Large" size="lg" />
        <tk:color-picker name="read_only_color" value="#6366f1" label="Read-only" readonly />
        <tk:color-picker name="disabled_color" label="Disabled" disabled />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box around the input; prefixed attributes reach the dropdown (`dropdown:align`), the panel (`popover:`), each swatch (`option:`) and the native input (`custom:`)." preview-class="grid gap-4 max-w-xs">
        <tk:color-picker
            name="tag_color"
            label="Tag color"
            dropdown:align="end"
            popover:class="w-64"
            option:class="rounded-full"
            custom:title="More colors"
        />
    </x-showcase.example>
</x-showcase.page>
