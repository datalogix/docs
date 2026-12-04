<?php

use Livewire\Component;

new class extends Component {
    public bool $showDetails = false;
};

?>
<x-showcase.page slug="transition">
    <x-showcase.example title="Default animation" description="Without `animation`, content shown with `x-show` grows in from half its size, and shrinks back when hidden. Click the button to toggle it." preview-class="grid gap-4 justify-items-start">
        <div x-data="{ open: true }" class="grid h-28 content-start justify-items-start gap-4">
            <tk:button x-on:click="open = ! open" label="Toggle" />

            <tk:transition x-show="open" class="rounded-lg border border-zinc-200 px-4 py-3 dark:border-white/10">
                <tk:text label="More information." />
            </tk:transition>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Animations" description="`animation` picks the effect: `fade`, `zoom`, `slide-up`, `slide-down`, `slide-left`, `slide-right`, the same with `-full` for the whole height or width, or `none`." preview-class="grid gap-4">
        <div x-data="{ open: true }" class="grid gap-4">
            <div>
                <tk:button x-on:click="open = ! open" icon="mdi:play" label="Play all" />
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach (['fade', 'zoom', 'slide-up', 'slide-down', 'slide-left', 'slide-right', 'slide-up-full', 'none'] as $animation)
                    <div class="h-14">
                        <tk:transition :$animation x-show="open" class="rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">
                            {{ $animation }}
                        </tk:transition>
                    </div>
                @endforeach
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Slide from the position" description="`slide` comes from the side given by the `data-position` of an ancestor with the `group` class, as popovers and toasts use it." preview-class="grid gap-4">
        <div x-data="{ open: true }" class="grid gap-4">
            <div>
                <tk:button x-on:click="open = ! open" icon="mdi:play" label="Play" />
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach (['top', 'bottom', 'left', 'right'] as $position)
                    <div class="group h-14" data-position="{{ $position }}">
                        <tk:transition animation="slide" x-show="open" class="rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-white/10">
                            {{ $position }}
                        </tk:transition>
                    </div>
                @endforeach
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Bound to Livewire"
        description="`x-show` can read a Livewire property through `$wire`, so the server state drives the transition."
        preview-class="grid gap-4 max-w-md"
        php="public bool $showDetails = false;"
    >
        <tk:switch wire:model.live="showDetails" label="Show order details" />

        <div class="h-24">
            <tk:transition animation="fade" x-show="$wire.showDetails" class="rounded-lg border border-zinc-200 p-4 dark:border-white/10">
                <tk:text size="sm" label="Order #1042 · 3 items · $ 164.40" />
            </tk:transition>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Sliding"
        preview-class="relative h-48 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        {{-- demo --}}
        <div x-data="{ open: false }" class="h-full">
            <div class="flex h-full items-end p-4">
                <tk:button x-on:click="open = ! open" icon="mdi:wifi-off" label="Toggle connection" />
            </div>
        {{-- /demo --}}

        <tk:transition
            animation="slide-down"
            x-show="open"
            class="fixed inset-x-0 top-0"
        >
            <tk:alert
                message="Connection lost."
                type="warning"
            />
        </tk:transition>

        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes and attributes, `x-show` included, go to the `<div>`." preview-class="grid gap-4">
        <div x-data="{ open: true }" class="grid h-28 content-start justify-items-start gap-4">
            <tk:button x-on:click="open = ! open" label="Toggle" />

            <tk:transition animation="zoom" x-show="open" class="rounded-full bg-zinc-900 px-4 py-2 text-sm text-white shadow-lg dark:bg-white dark:text-zinc-900">
                Saved
            </tk:transition>
        </div>
    </x-showcase.example>
</x-showcase.page>
