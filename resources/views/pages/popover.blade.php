<?php

use Livewire\Component;

new class extends Component {
    public bool $onlyActive = false;

    public string $sort = 'name';

    public ?string $sharedVia = null;

    public string $label = 'blue';

    public function share(string $channel): void
    {
        $this->sharedVia = $channel;
    }
};

?>
<x-showcase.page slug="popover">
    <x-showcase.example
        title="Usage"
        php="public bool $onlyActive = false;

public string $sort = 'name';"
    >
        <tk:dropdown align="end">
            <tk:button
                icon="mdi:filter"
                label="Filters"
            />

            <tk:popover
                keep-open
                class="w-72 space-y-4 p-4"
            >
                <tk:checkbox
                    wire:model.live="onlyActive"
                    label="Only active"
                />
                <tk:select
                    wire:model.live="sort"
                    label="Sort by"
                    :options="['name' => 'Name', 'date' => 'Date']"
                />
            </tk:popover>
        </tk:dropdown>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Only active: <strong class="text-zinc-900 dark:text-white">{{ $onlyActive ? 'yes' : 'no' }}</strong>, sort: <strong class="text-zinc-900 dark:text-white">{{ $sort }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Without `keep-open`"
        php="public ?string $sharedVia = null;

public function share(string $channel): void
{
    $this->sharedVia = $channel;
}"
    >
        <tk:dropdown>
            <tk:button label="Share" />

            <tk:popover class="flex gap-1 p-2">
                <tk:button
                    icon="mdi:email"
                    tooltip="Email"
                    wire:click="share('email')"
                />
                <tk:button
                    icon="mdi:link"
                    tooltip="Copy link"
                    wire:click="share('link')"
                />
            </tk:popover>
        </tk:dropdown>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Shared via: <strong class="text-zinc-900 dark:text-white">{{ $sharedVia ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A color palette"
        description="A data-driven panel: each swatch sets a Livewire property and closes the popover."
        php="public string $label = 'blue';"
    >
        <tk:dropdown>
            <tk:button variant="outline" icon="mdi:palette" :label="ucfirst($label)" />

            <tk:popover class="grid grid-cols-4 gap-2 p-3">
                @foreach (['red' => 'bg-red-500', 'orange' => 'bg-orange-500', 'amber' => 'bg-amber-500', 'green' => 'bg-green-500', 'teal' => 'bg-teal-500', 'sky' => 'bg-sky-500', 'blue' => 'bg-blue-500', 'violet' => 'bg-violet-500'] as $color => $swatch)
                    <button
                        type="button"
                        wire:key="swatch-{{ $color }}"
                        wire:click="$set('label', '{{ $color }}')"
                        aria-label="{{ ucfirst($color) }}"
                        @class(['size-8 rounded-full ring-offset-2 dark:ring-offset-zinc-800', $swatch, 'ring-2 ring-zinc-900 dark:ring-white' => $label === $color])
                    ></button>
                @endforeach
            </tk:popover>
        </tk:dropdown>
    </x-showcase.example>

    <x-showcase.example title="Position" description="`position` and `align` are set on the `tk:dropdown` around the popover.">
        @foreach (['top', 'bottom', 'left', 'right'] as $position)
            <tk:dropdown :$position>
                <tk:button variant="outline" :label="ucfirst($position)" />

                <tk:popover class="p-3 text-sm">Opens to the {{ $position }}.</tk:popover>
            </tk:dropdown>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the font size, padding, minimum width and maximum height, from `xs` to `3xl`.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:dropdown>
                <tk:button variant="outline" :label="'Size '.$size" />

                <tk:popover :$size>The weekly report is ready.</tk:popover>
            </tk:dropdown>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the visible panel; the panel scrolls past the maximum height of its `size`, which a `max-h-*` class changes. `container:` reaches the outer `popover` element.">
        <tk:dropdown>
            <tk:button icon="mdi:history" label="Recent orders" />

            <tk:popover class="max-h-48 w-64 p-0" container:id="recent-orders">
                <ul class="divide-y divide-zinc-200 text-sm dark:divide-white/10">
                    @foreach (range(1042, 1031) as $number)
                        <li class="px-4 py-2">Order #{{ $number }}</li>
                    @endforeach
                </ul>
            </tk:popover>
        </tk:dropdown>
    </x-showcase.example>
</x-showcase.page>
