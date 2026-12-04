<?php

use Livewire\Component;

new class extends Component {
    public array $orderList = [];

    public int $published = 0;

    public int $saved = 0;

    public ?string $lastAction = null;

    public function mount(): void
    {
        $this->resetOrders();
    }

    public function with(): array
    {
        return ['orders' => collect($this->orderList)->map(fn (array $order) => (object) $order)];
    }

    public function publish(): void
    {
        usleep(800000);

        $this->published++;
    }

    public function save(): void
    {
        usleep(800000);

        $this->saved++;
        $this->lastAction = 'Saved';
    }

    public function edit(): void
    {
        $this->lastAction = 'Edit clicked';
    }

    public function saveAndPublish(): void
    {
        $this->lastAction = 'Saved and published';
    }

    public function saveAsTemplate(): void
    {
        $this->lastAction = 'Saved as template';
    }

    public function duplicate(int $id): void
    {
        $order = collect($this->orderList)->firstWhere('id', $id);
        $next = max(array_column($this->orderList, 'id')) + 1;

        $this->orderList[] = ['id' => $next, 'number' => '#'.$next.' (copy of '.$order['number'].')'];
        $this->lastAction = 'Duplicated order '.$order['number'];
    }

    public function delete(int $id): void
    {
        $this->orderList = array_values(array_filter($this->orderList, fn (array $order) => $order['id'] !== $id));
        $this->lastAction = 'Deleted order #'.$id;
    }

    public function resetOrders(): void
    {
        $this->orderList = [
            ['id' => 1042, 'number' => '#1042'],
            ['id' => 1043, 'number' => '#1043'],
            ['id' => 1044, 'number' => '#1044'],
        ];
    }
};

?>
<x-showcase.page slug="button">
    <x-showcase.example
        title="Livewire actions and forms"
        php="public function publish(): void
{
    // ...
}

public function save(): void
{
    // ...
}"
    >
        <tk:button
            variant="primary"
            wire:click="publish"
        >
            Publish
        </tk:button>

        <form wire:submit="save">
            <tk:button
                type="submit"
                variant="primary"
            >
                Save
            </tk:button>
        </form>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Published: <strong class="text-zinc-900 dark:text-white">{{ $published }}</strong>, saved: <strong class="text-zinc-900 dark:text-white">{{ $saved }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Links and icon-only buttons"
        php="public function edit(): void
{
    // ...
}"
    >
        <tk:button
            href="#links-and-icon-only-buttons"
            icon="mdi:plus"
        >
            New order
        </tk:button>
        <tk:button
            icon="mdi:pencil"
            tooltip="Edit"
            wire:click="edit"
        />
        <tk:button
            icon="mdi:close"
            variant="ghost"
            circle
            aria-label="Close"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Group"
        php="public function save(): void
{
    // ...
}

public function saveAndPublish(): void
{
    // ...
}

public function saveAsTemplate(): void
{
    // ...
}"
    >
        <tk:button.group>
            <tk:button
                variant="primary"
                wire:click="save"
            >
                Save
            </tk:button>
            <tk:button.menu
                variant="primary"
                icon="mdi:chevron-down"
                tooltip="More save options"
                dropdown:align="end"
                :items="[
                    ['label' => 'Save and publish', 'action' => 'saveAndPublish'],
                    ['label' => 'Save as template', 'action' => 'saveAsTemplate'],
                ]"
            />
        </tk:button.group>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Row actions from data"
        preview-class="grid gap-2 max-w-md"
        php="public array $orderList = [
    ['id' => 1042, 'number' => '#1042'],
    // ...
];

public function with(): array
{
    return ['orders' => collect($this->orderList)->map(fn (array $order) => (object) $order)];
}

public function duplicate(int $id): void
{
    // ...
}

public function delete(int $id): void
{
    // ...
}"
    >
        @foreach ($orders as $order)
            <div
                wire:key="order-{{ $order->id }}"
                class="flex items-center justify-between"
            >
                <span>{{ $order->number }}</span>

                <tk:button.menu
                    :items="[
                        ['label' => 'Edit', 'icon' => 'mdi:pencil', 'href' => '#order-'.$order->id.'-edit'],
                        ['label' => 'Duplicate', 'icon' => 'mdi:content-copy', 'action' => 'duplicate('.$order->id.')'],
                        null,
                        ['label' => 'Delete', 'icon' => 'mdi:trash', 'variant' => 'danger', 'action' => 'delete('.$order->id.')'],
                    ]"
                />
            </div>
        @endforeach

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetOrders">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Variants" description="`variant` picks the style: `primary` for the main action, `danger` for destructive ones, `ghost` and `subtle` for quiet actions, and the status variants `info`, `success` and `warning`.">
        @foreach (['outline', 'filled', 'ghost', 'subtle', 'primary', 'accent', 'inverse', 'info', 'success', 'danger', 'warning'] as $variant)
            <tk:button :$variant>{{ ucfirst($variant) }}</tk:button>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Colors" description="`color` tints the `filled`, `outline`, `ghost` and `subtle` variants, and replaces the accent color of `primary`.">
        <tk:button variant="filled" color="green">Approve</tk:button>
        <tk:button variant="outline" color="red">Reject</tk:button>
        <tk:button variant="ghost" color="blue">Details</tk:button>
        <tk:button variant="subtle" color="amber">Snooze</tk:button>
        <tk:button variant="primary" color="violet">Upgrade</tk:button>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets height, padding, font size and icon size, from `xs` to `3xl`.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:button :$size icon="mdi:download">Size {{ $size }}</tk:button>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Icons, badge and kbd" description="The element props sit around the text: `icon` before it, `icon-trailing` after it, plus `badge` and `kbd`.">
        <tk:button variant="danger" icon="mdi:trash-can-outline">Delete</tk:button>
        <tk:button icon-trailing="mdi:chevron-right">Next</tk:button>
        <tk:button icon="mdi:inbox" badge="3">Inbox</tk:button>
        <tk:button icon="mdi:magnify" kbd="⌘K">Search</tk:button>
    </x-showcase.example>

    <x-showcase.example title="Disabled" description="`disabled` turns the button off. A link loses its `href` and gets `role=&quot;link&quot;` and `aria-disabled=&quot;true&quot;`.">
        <tk:button href="#disabled" disabled>Disabled link</tk:button>
        <tk:button variant="primary" disabled>Disabled</tk:button>
    </x-showcase.example>

    <x-showcase.example
        title="Loading spinner"
        description="`loading` picks another spinner (`infinity`, `bar`, `dots`, `ring` or `ball`) or, with `false`, turns it off."
        php="public function publish(): void
{
    // ...
}"
    >
        <tk:button wire:click="publish" loading="dots">Dots spinner</tk:button>
        <tk:button wire:click="publish" :loading="false">No spinner</tk:button>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Published: <strong class="text-zinc-900 dark:text-white">{{ $published }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Toolbar" description="`size` on `tk:button.group` sets the size of the buttons inside that do not set their own.">
        <tk:button.group size="sm">
            <tk:button icon="mdi:format-align-left" aria-label="Align left" />
            <tk:button icon="mdi:format-align-center" aria-label="Align center" />
            <tk:button icon="mdi:format-align-right" aria-label="Align right" />
        </tk:button.group>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<button>`; prefixed attributes reach the inner parts: `icon:` the icon, `tooltip:` the tooltip options, `loading:` the spinner.">
        <tk:button class="w-full sm:w-auto" icon="mdi:download" icon:class="text-emerald-500" wire:click="publish" loading:label="Exporting...">
            Export
        </tk:button>
        <tk:button icon="mdi:information-outline" tooltip="Shown below" tooltip:position="bottom" />
    </x-showcase.example>
</x-showcase.page>
