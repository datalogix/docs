<?php

use Livewire\Component;

new class extends Component {
    public array $folderList = [
        ['id' => 1, 'name' => 'Inbox'],
        ['id' => 2, 'name' => 'Invoices'],
        ['id' => 3, 'name' => 'Archive'],
    ];

    public string $sort = 'name';

    public array $columns = ['email'];

    public ?string $lastAction = null;

    public function with(): array
    {
        return ['folders' => collect($this->folderList)->map(fn (array $folder) => (object) $folder)];
    }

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

    public function export(string $format): void
    {
        $this->lastAction = 'Exported '.strtoupper($format);
    }

    public function move(int $id): void
    {
        $this->lastAction = 'Moved to '.collect($this->folderList)->firstWhere('id', $id)['name'];
    }
};

?>
<x-showcase.page slug="menu">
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
            <tk:dropdown.button label="Actions" />

            <tk:menu>
                <tk:menu.item
                    icon="mdi:pencil"
                    wire:click="edit"
                    kbd="E"
                >
                    Edit
                </tk:menu.item>
                <tk:menu.item
                    icon="mdi:content-copy"
                    wire:click="duplicate"
                >
                    Duplicate
                </tk:menu.item>
                <tk:menu.separator />
                <tk:menu.item
                    icon="mdi:trash-can"
                    variant="danger"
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
        title="From data"
        php="public function logout(): void
{
    // ...
}"
    >
        <tk:menu
            :items="[
                ['label' => 'Profile', 'href' => '#from-data', 'icon' => 'mdi:account'],
                ['label' => 'Settings', 'href' => '#from-data', 'icon' => 'mdi:cog'],
                null,
                ['label' => 'Sign out', 'action' => 'logout', 'icon' => 'mdi:logout'],
            ]"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Groups and submenus"
        php="public array $folderList = [
    ['id' => 1, 'name' => 'Inbox'],
    // ...
];

public function with(): array
{
    return ['folders' => collect($this->folderList)->map(fn (array $folder) => (object) $folder)];
}

public function export(string $format): void
{
    // ...
}

public function move(int $id): void
{
    // ...
}"
    >
        <tk:menu>
            <tk:menu.group label="Export">
                <tk:menu.item wire:click="export('csv')">CSV</tk:menu.item>
                <tk:menu.item wire:click="export('pdf')">PDF</tk:menu.item>
            </tk:menu.group>

            <tk:menu.submenu
                label="Move to"
                icon="mdi:folder-move"
            >
                @foreach ($folders as $folder)
                    <tk:menu.item
                        wire:click="move({{ $folder->id }})"
                        wire:key="folder-{{ $folder->id }}"
                    >
                        {{ $folder->name }}
                    </tk:menu.item>
                @endforeach
            </tk:menu.submenu>
        </tk:menu>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Checkable items bound to Livewire"
        php="public string $sort = 'name';

public array $columns = ['email'];"
    >
        <tk:menu>
            <tk:menu.radio.group
                label="Sort by"
                wire:model.live="sort"
                :items="['name' => 'Name', 'date' => 'Date']"
            />
            <tk:menu.checkbox.group
                label="Columns"
                wire:model.live="columns"
                :items="['email' => 'Email', 'phone' => 'Phone']"
                keep-open
            />
        </tk:menu>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">
            Sort: <strong class="text-zinc-900 dark:text-white">{{ $sort }}</strong>,
            columns: <strong class="text-zinc-900 dark:text-white">{{ $columns ? implode(', ', $columns) : '—' }}</strong>
        </span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="In place" description="A `tk:menu` outside a dropdown is shown in place, as a plain list of actions. Items without an icon keep the space so labels line up.">
        <tk:menu class="w-60">
            <tk:menu.item icon="mdi:account-outline">Profile</tk:menu.item>
            <tk:menu.item icon="mdi:bell-outline" badge="4">Notifications</tk:menu.item>
            <tk:menu.item suffix="Pro">Billing</tk:menu.item>
            <tk:menu.item icon="mdi:lock-outline" disabled>Security</tk:menu.item>
        </tk:menu>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the size of the menu and is inherited by its items.">
        @foreach (['xs', 'sm', 'md', 'lg'] as $size)
            <tk:dropdown>
                <tk:dropdown.button :label="'Size '.$size" :$size />

                <tk:menu :$size :items="[
                    ['label' => 'Rename', 'icon' => 'mdi:pencil'],
                    ['label' => 'Share', 'icon' => 'mdi:share-variant-outline'],
                    null,
                    ['label' => 'Delete', 'icon' => 'mdi:trash-can-outline', 'variant' => 'danger'],
                ]" />
            </tk:dropdown>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Checkboxes and radios" preview-class="flex flex-wrap items-start gap-4" description="`tk:menu.checkbox` and `tk:menu.radio` also work alone, with `checked`; `icon-on` and `icon-off` change the icons. `tk:menu.heading` adds a muted heading.">
        <tk:menu class="w-56" keep-open>
            <tk:menu.heading label="Canvas" />
            <tk:menu.checkbox checked>Show grid</tk:menu.checkbox>
            <tk:menu.checkbox>Show rulers</tk:menu.checkbox>
        </tk:menu>

        <tk:menu class="w-56" keep-open>
            <tk:menu.heading label="Theme" />
            <tk:menu.radio.group value="system">
                <tk:menu.radio value="light" icon-on="mdi:white-balance-sunny" icon-off="mdi:circle-small">Light</tk:menu.radio>
                <tk:menu.radio value="dark" icon-on="mdi:weather-night" icon-off="mdi:circle-small">Dark</tk:menu.radio>
                <tk:menu.radio value="system" icon-on="mdi:monitor" icon-off="mdi:circle-small">System</tk:menu.radio>
            </tk:menu.radio.group>
        </tk:menu>
    </x-showcase.example>

    <x-showcase.example title="Prepend and append" description="The `prepend` and `append` slots add content before and after the items, such as the signed-in user or a footer note.">
        <tk:menu class="w-64">
            <x-slot:prepend>
                <div class="flex items-center gap-2 px-2 py-1.5">
                    <tk:avatar name="Maria Silva" size="sm" />
                    <div class="grid text-sm">
                        <span class="font-medium">Maria Silva</span>
                        <span class="text-xs text-zinc-500">maria@example.com</span>
                    </div>
                </div>
            </x-slot:prepend>

            <tk:menu.separator />
            <tk:menu.item icon="mdi:account-outline">Profile</tk:menu.item>
            <tk:menu.item icon="mdi:logout">Sign out</tk:menu.item>

            <x-slot:append>
                <p class="px-2 py-1.5 text-xs text-zinc-500">Version 2.4.0</p>
            </x-slot:append>
        </tk:menu>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the menu box; `item:` reaches each item from `items`, and on a group `heading:` reaches its heading.">
        <tk:menu
            class="w-60"
            item:class="font-normal"
            :items="[
                ['label' => 'Starred', 'icon' => 'mdi:star-outline'],
                ['label' => 'Recent', 'icon' => 'mdi:history'],
            ]"
        >
            <tk:menu.group label="Labels" heading:class="text-blue-600">
                <tk:menu.item icon="mdi:tag-outline">Work</tk:menu.item>
                <tk:menu.item icon="mdi:tag-outline">Personal</tk:menu.item>
            </tk:menu.group>
        </tk:menu>
    </x-showcase.example>
</x-showcase.page>
