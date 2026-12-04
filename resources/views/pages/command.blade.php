<?php

use Livewire\Component;

new class extends Component {
    public array $pageList = [
        ['id' => 1, 'title' => 'Dashboard', 'icon' => 'mdi:view-dashboard-outline'],
        ['id' => 2, 'title' => 'Orders', 'icon' => 'mdi:cart-outline'],
        ['id' => 3, 'title' => 'Customers', 'icon' => 'mdi:account-group-outline'],
        ['id' => 4, 'title' => 'Invoices', 'icon' => 'mdi:file-document-outline'],
        ['id' => 5, 'title' => 'Reports', 'icon' => 'mdi:chart-line'],
        ['id' => 6, 'title' => 'Settings', 'icon' => 'mdi:cog-outline'],
    ];

    public ?string $lastCommand = null;

    public array $pinned = [];

    public function with(): array
    {
        return ['pages' => collect($this->pageList)->map(fn (array $page) => (object) $page)];
    }

    public function createInvoice(): void
    {
        $this->lastCommand = 'New invoice';
    }

    public function inviteMember(): void
    {
        $this->lastCommand = 'Invite member';
    }

    public function openSettings(): void
    {
        $this->lastCommand = 'Settings';
    }

    public function go(int $id): void
    {
        $this->lastCommand = 'Go to '.collect($this->pageList)->firstWhere('id', $id)['title'];
    }

    public function pin(string $page): void
    {
        $this->pinned = array_values(array_unique([...$this->pinned, $page]));
    }
};

?>
<x-showcase.page slug="command">
    <x-showcase.example
        title="Usage"
        demo
        preview-class="grid gap-4 max-w-md"
        php="public function createInvoice(): void
{
    // ...
}

public function inviteMember(): void
{
    // ...
}

public function openSettings(): void
{
    // ...
}"
    >
        <tk:command label="Commands">
            <tk:listbox.item
                icon="mdi:plus"
                wire:click="createInvoice"
            >
                New invoice
            </tk:listbox.item>
            <tk:listbox.item
                icon="mdi:user"
                wire:click="inviteMember"
            >
                Invite member
            </tk:listbox.item>
            <tk:listbox.item
                icon="mdi:settings"
                wire:click="openSettings"
            >
                Settings
            </tk:listbox.item>
        </tk:command>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last command: <strong class="text-zinc-900 dark:text-white">{{ $lastCommand ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="As a command palette"
        php="public function createInvoice(): void
{
    // ...
}

public function openSettings(): void
{
    // ...
}"
    >
        <tk:command.modal shortcut="mod.slash">
            <x-slot:content>
                <tk:listbox.item
                    icon="mdi:plus"
                    wire:click="createInvoice"
                >
                    New invoice
                </tk:listbox.item>
                <tk:listbox.item
                    icon="mdi:settings"
                    wire:click="openSettings"
                >
                    Settings
                </tk:listbox.item>
            </x-slot:content>
        </tk:command.modal>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last command: <strong class="text-zinc-900 dark:text-white">{{ $lastCommand ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Your own trigger"
        php="public array $pinned = [];

public function pin(string $page): void
{
    $this->pinned = array_values(array_unique([...$this->pinned, $page]));
}"
    >
        <tk:command.modal
            name="palette"
            :close-on-select="false"
        >
            <tk:button
                icon="mdi:search"
                label="Find a page"
            />

            <x-slot:content>
                <tk:listbox.item x-on:click="$wire.pin('dashboard')">Pin Dashboard</tk:listbox.item>
                <tk:listbox.item x-on:click="$wire.pin('invoices')">Pin Invoices</tk:listbox.item>
            </x-slot:content>
        </tk:command.modal>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Pinned: <strong class="text-zinc-900 dark:text-white">{{ $pinned ? implode(', ', $pinned) : '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4 max-w-md"
        php="public array $pageList = [
    ['id' => 1, 'title' => 'Dashboard', 'icon' => 'mdi:view-dashboard-outline'],
    // ...
];

public function with(): array
{
    return ['pages' => collect($this->pageList)->map(fn (array $page) => (object) $page)];
}

public function go(int $id): void
{
    // ...
}"
    >
        <tk:command label="Pages">
            @foreach ($pages as $page)
                <tk:listbox.item
                    :label="$page->title"
                    :icon="$page->icon"
                    wire:click="go({{ $page->id }})"
                    wire:key="page-{{ $page->id }}"
                />
            @endforeach
        </tk:command>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last command: <strong class="text-zinc-900 dark:text-white">{{ $lastCommand ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Items from an array"
        description="`items` renders items after the slot: a string is a label, an array holds the item's props. A `disabled` item stays visible but cannot be selected."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:command
            label="Status"
            :items="[
                'Open',
                ['label' => 'In progress', 'icon' => 'mdi:progress-clock'],
                ['label' => 'Done', 'icon' => 'mdi:check'],
                ['label' => 'Archived', 'icon' => 'mdi:archive-outline', 'disabled' => true],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the search box, the items, the rounding and the height of the list.">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:command :$size class="w-64" :items="['Copy', 'Paste', 'Duplicate']" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Search options"
        description="`hide-empty` shows nothing until the user types, `no-records` changes the empty message and `clear-on-select` empties the search box after a selection."
        preview-class="grid gap-4 sm:grid-cols-2"
    >
        <tk:command hide-empty search:placeholder="Type a country..." :items="['Brazil', 'Portugal', 'Spain', 'France', 'Germany']" />

        <tk:command no-records="No fruit matches" clear-on-select :items="['Apple', 'Banana', 'Cherry', 'Grape']" />
    </x-showcase.example>

    <x-showcase.example
        title="Without search"
        description="`searchable` set to `false` removes the search box. The list takes focus itself; arrow keys, Home, End and Space work on it."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:command :searchable="false" color="blue" label="Sort by">
            <tk:listbox.item icon="mdi:sort-calendar-descending">Newest first</tk:listbox.item>
            <tk:listbox.item icon="mdi:sort-calendar-ascending">Oldest first</tk:listbox.item>
            <tk:listbox.item icon="mdi:sort-alphabetical-ascending">Name</tk:listbox.item>
        </tk:command>
    </x-showcase.example>

    <x-showcase.example title="A shortcut on your own trigger" description="With your own trigger, give it the same `kbd` as the `shortcut` to show the keys: ⌘/ on a Mac, Ctrl / elsewhere.">
        <tk:command.modal shortcut="mod.slash">
            <tk:button icon="mdi:magnify" label="Go to" kbd="mod.slash" />

            <x-slot:content>
                <tk:listbox.item icon="mdi:view-dashboard-outline">Dashboard</tk:listbox.item>
                <tk:listbox.item icon="mdi:file-document-outline">Invoices</tk:listbox.item>
                <tk:listbox.item icon="mdi:chart-line">Reports</tk:listbox.item>
            </x-slot:content>
        </tk:command.modal>
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`searched`, `highlighted` and `selected` are dispatched on the command itself; listen on the tag with `x-on:`."
        preview-class="grid gap-4 max-w-md"
    >
        <div x-data="{ query: '', highlighted: null, selected: null }" class="grid gap-3">
            <tk:command
                x-on:searched="query = $event.detail.query"
                x-on:highlighted="highlighted = $event.detail.item?.li.textContent.trim()"
                x-on:selected="selected = $event.detail.item.li.textContent.trim()"
            >
                <tk:listbox.item icon="mdi:archive-outline">Archive</tk:listbox.item>
                <tk:listbox.item icon="mdi:email-outline">Mark as unread</tk:listbox.item>
                <tk:listbox.item icon="mdi:trash-can-outline">Delete</tk:listbox.item>
            </tk:command>

            {{-- demo --}}
            <dl class="grid grid-cols-[auto_1fr] gap-x-3 text-sm text-zinc-500">
                <dt>Query</dt><dd class="text-zinc-900 dark:text-white" x-text="query || '—'"></dd>
                <dt>Highlighted</dt><dd class="text-zinc-900 dark:text-white" x-text="highlighted ?? '—'"></dd>
                <dt>Selected</dt><dd class="text-zinc-900 dark:text-white" x-text="selected ?? '—'"></dd>
            </dl>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Prefixed attributes reach the parts: `trigger:` the Search button, `search:` the search box, `no-records:` the empty message and `modal:` the dialog."
    >
        <tk:command.modal
            class="w-xl"
            modal:class="mt-32"
            trigger:label="Commands"
            trigger:icon="mdi:console"
            search:placeholder="Type a command"
            no-records:label="No command found"
        >
            <x-slot:content>
                <tk:listbox.item icon="mdi:cog-outline">Settings</tk:listbox.item>
                <tk:listbox.item icon="mdi:logout">Sign out</tk:listbox.item>
            </x-slot:content>
        </tk:command.modal>
    </x-showcase.example>
</x-showcase.page>
