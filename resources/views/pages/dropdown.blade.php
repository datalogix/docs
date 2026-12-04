<?php

use Livewire\Component;

new class extends Component {
    public array $customers = [
        ['id' => 1, 'name' => 'Ana Souza'],
        ['id' => 2, 'name' => 'Bruno Lima'],
        ['id' => 3, 'name' => 'Carla Mendes'],
    ];

    public bool $onlyActive = false;

    public string $sort = 'name';

    public ?string $lastAction = null;

    public int $notifications = 0;

    public function edit(): void
    {
        $this->lastAction = 'Edit';
    }

    public function duplicate(): void
    {
        $this->lastAction = 'Duplicate';
    }

    public function delete(): void
    {
        $this->lastAction = 'Delete';
    }

    public function logout(): void
    {
        $this->lastAction = 'Sign out';
    }

    public function act(string $action): void
    {
        $this->lastAction = $action;
    }

    public function loadNotifications(): void
    {
        $this->notifications++;
    }
};

?>
<x-showcase.page slug="dropdown">
    <x-showcase.example
        title="Usage"
        demo
        php="public function edit(): void
{
    // ...
}

public function duplicate(): void
{
    // ...
}

public function delete(): void
{
    // ...
}"
    >
        <tk:dropdown>
            <tk:dropdown.button label="Options" />

            <tk:menu>
                <tk:menu.item
                    icon="mdi:pencil"
                    wire:click="edit"
                >
                    Edit
                </tk:menu.item>
                <tk:menu.item
                    icon="mdi:content-copy"
                    wire:click="duplicate"
                >
                    Duplicate
                </tk:menu.item>
                <tk:menu.item
                    icon="mdi:trash-can"
                    wire:click="delete"
                >
                    Delete
                </tk:menu.item>
            </tk:menu>
        </tk:dropdown>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Any content in the panel"
        php="public bool $onlyActive = false;

public string $sort = 'name';"
    >
        <tk:dropdown align="end">
            <tk:dropdown.button
                label="Filters"
                icon="mdi:filter"
            />

            <tk:popover
                keep-open
                class="w-64 p-4"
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
        <span class="text-sm text-zinc-500">
            Only active: <strong class="text-zinc-900 dark:text-white">{{ $onlyActive ? 'yes' : 'no' }}</strong>,
            sort: <strong class="text-zinc-900 dark:text-white">{{ $sort }}</strong>
        </span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A trigger of your own"
        php="public function logout(): void
{
    // ...
}"
    >
        <tk:dropdown
            position="top"
            align="start"
        >
            <tk:avatar
                name="Maria Silva"
                as="button"
            />

            <tk:menu>
                <tk:menu.item wire:click="logout">Sign out</tk:menu.item>
            </tk:menu>
        </tk:dropdown>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Position and align" description="`position` picks the side of the trigger the panel opens on, and `align` how it lines up with it. With no room, the panel flips to the other side.">
        @foreach (['top', 'bottom', 'start', 'end'] as $position)
            <tk:dropdown :$position align="center">
                <tk:dropdown.button :label="ucfirst($position)" />

                <tk:menu>
                    <tk:menu.item>Profile</tk:menu.item>
                    <tk:menu.item>Settings</tk:menu.item>
                </tk:menu>
            </tk:dropdown>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Button arrow and animation" description="`arrow` changes the chevron (or removes it with `false`), `animate` bound to `false` keeps it still, and `animation` sets how the panel appears.">
        <tk:dropdown animation="fade">
            <tk:dropdown.button label="Sort" arrow="mdi:unfold-more-horizontal" :animate="false" />

            <tk:menu>
                <tk:menu.item>Newest</tk:menu.item>
                <tk:menu.item>Oldest</tk:menu.item>
            </tk:menu>
        </tk:dropdown>

        <tk:dropdown animation="slide-down">
            <tk:dropdown.button label="Export" variant="primary" icon="mdi:download" />

            <tk:menu>
                <tk:menu.item icon="mdi:file-delimited-outline">CSV</tk:menu.item>
                <tk:menu.item icon="mdi:file-excel-outline">Excel</tk:menu.item>
                <tk:menu.item icon="mdi:file-pdf-box">PDF</tk:menu.item>
            </tk:menu>
        </tk:dropdown>

        <tk:dropdown animation="zoom">
            <tk:dropdown.button icon="mdi:dots-vertical" :arrow="false" variant="ghost" aria-label="More" />

            <tk:menu>
                <tk:menu.item>Archive</tk:menu.item>
                <tk:menu.item>Report</tk:menu.item>
            </tk:menu>
        </tk:dropdown>
    </x-showcase.example>

    <x-showcase.example
        title="Rows from data"
        description="One dropdown per row with `@foreach`; each menu acts on its own customer."
        preview-class="grid gap-2 max-w-md"
        php="public array $customers = [
    ['id' => 1, 'name' => 'Ana Souza'],
    // ...
];

public function act(string $action): void
{
    // ...
}"
    >
        @foreach ($customers as $customer)
            <div wire:key="customer-{{ $customer['id'] }}" class="flex items-center justify-between rounded-lg border border-zinc-200 px-3 py-2 dark:border-white/10">
                <span class="text-sm">{{ $customer['name'] }}</span>

                <tk:dropdown align="end">
                    <tk:dropdown.button label="Actions" size="sm" variant="ghost" />

                    <tk:menu>
                        <tk:menu.item icon="mdi:email-outline" wire:click="act('Emailed {{ $customer['name'] }}')">Send email</tk:menu.item>
                        <tk:menu.item icon="mdi:block-helper" wire:click="act('Blocked {{ $customer['name'] }}')">Block</tk:menu.item>
                    </tk:menu>
                </tk:dropdown>
            </div>
        @endforeach

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`opened` and `closed` are dispatched on the tag. Keep your state on a parent, under a name other than `open`; `@opened` can also call a Livewire action."
        php="public int $notifications = 0;

public function loadNotifications(): void
{
    $this->notifications++;
}"
    >
        <div x-data="{ isOpen: false }" class="flex flex-wrap items-center gap-3">
            <tk:dropdown @opened="isOpen = true; $wire.loadNotifications()" @closed="isOpen = false">
                <tk:dropdown.button label="Notifications" icon="mdi:bell-outline" />

                <tk:menu>
                    <tk:menu.item icon="mdi:cart-outline">New order #1042</tk:menu.item>
                    <tk:menu.item icon="mdi:account-plus-outline">New customer signed up</tk:menu.item>
                </tk:menu>
            </tk:dropdown>

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Open: <strong class="text-zinc-900 dark:text-white" x-text="isOpen ? 'yes' : 'no'"></strong>,
                loaded <strong class="text-zinc-900 dark:text-white">{{ $notifications }}</strong> times
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes on `tk:dropdown` go to its inline-flex wrapper; the trigger and the panel are your own tags, so style them directly.">
        <tk:dropdown class="ms-auto">
            <tk:dropdown.button label="Options" variant="ghost" arrow="mdi:chevron-up-down" />

            <tk:menu class="min-w-48">
                <tk:menu.item icon="mdi:pencil">Edit</tk:menu.item>
                <tk:menu.item icon="mdi:archive-outline">Archive</tk:menu.item>
            </tk:menu>
        </tk:dropdown>
    </x-showcase.example>
</x-showcase.page>
