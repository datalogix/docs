<?php

use Livewire\Component;

new class extends Component {
    public bool $wrap = true;

    public array $formats = ['bold'];

    public function updatedWrap(): void
    {
        usleep(500_000);
    }
};

?>
<x-showcase.page slug="toggle">
    <x-showcase.example
        title="Usage"
        php="public bool $wrap = true;

public function updatedWrap(): void
{
    usleep(500_000); // a slow request, to see the spinner
}"
    >
        <tk:toggle wire:model.live="wrap">Wrap lines</tk:toggle>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Wrap: <strong class="text-zinc-900 dark:text-white">{{ $wrap ? 'true' : 'false' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Variants and colors" description="`variant` is `filled`, `ghost`, `subtle` or the default outline; `color` tints the pressed state." preview-class="grid gap-3">
        <div class="flex flex-wrap items-center gap-3">
            @foreach (['outline', 'filled', 'ghost', 'subtle'] as $variant)
                <tk:toggle :variant="$variant === 'outline' ? null : $variant" icon="mdi:star" checked>{{ ucfirst($variant) }}</tk:toggle>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @foreach (['blue', 'green', 'amber', 'red'] as $color)
                <tk:toggle :$color icon="mdi:heart" checked>{{ ucfirst($color) }}</tk:toggle>
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example title="Sizes and disabled" description="`size` scales the button from `xs` to `3xl`; `disabled` blocks it.">
        @foreach (['xs', 'sm', 'md', 'lg'] as $size)
            <tk:toggle :$size icon="mdi:pin">{{ strtoupper($size) }}</tk:toggle>
        @endforeach
        <tk:toggle icon="mdi:lock" disabled>Disabled</tk:toggle>
    </x-showcase.example>

    <x-showcase.example title="With description" description="With `description` or `help`, the button sits next to the texts; `align` places it on either side." preview-class="grid gap-4 max-w-md">
        <tk:toggle name="compact" icon="mdi:view-compact" description="Shows more rows on the screen." help="Applies to every table.">Compact mode</tk:toggle>
        <tk:toggle name="notify_team" icon="mdi:bell" description="Tell the team about this change." align="justify-right">Notify team</tk:toggle>
    </x-showcase.example>

    <x-showcase.example
        title="Toolbar from data"
        description="Toggles bound to the same array property each add or remove their own `value`."
        php="public array $formats = ['bold'];"
    >
        <div class="flex gap-1">
            @foreach (['bold' => 'mdi:format-bold', 'italic' => 'mdi:format-italic', 'underline' => 'mdi:format-underline', 'strikethrough' => 'mdi:format-strikethrough'] as $format => $icon)
                <div wire:key="format-{{ $format }}">
                    <tk:toggle wire:model.live="formats" :value="$format" :$icon :tooltip="ucfirst($format)" variant="ghost" />
                </div>
            @endforeach
        </div>
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Formats: <strong class="text-zinc-900 dark:text-white">{{ implode(', ', $formats) ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the button; prefixed attributes reach the icons (`icon-on:`, `icon-off:`) and the state texts (`label-checked:`)." >
        <tk:toggle name="pin" icon="mdi:pin" tooltip="Pin" class="rounded-full" icon-on:class="text-amber-500" checked />
        <tk:toggle name="star" icon-on="mdi:star" icon-off="mdi:star-outline" label-on="Starred" label-off="Star" icon-on:class="text-yellow-400" label-checked:class="font-semibold" checked />
    </x-showcase.example>
</x-showcase.page>
