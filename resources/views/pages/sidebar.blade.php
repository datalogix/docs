<?php

use Livewire\Component;

new class extends Component {
    public array $menu = [
        ['label' => 'Dashboard', 'href' => '/components/sidebar', 'icon' => 'mdi:view-dashboard'],
        ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
        ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
        ['label' => 'Settings', 'href' => '#settings', 'icon' => 'mdi:cog'],
    ];

    public bool $helpOpen = false;
};

?>
<x-showcase.page slug="sidebar">
    <x-showcase.example
        title="Usage"
        preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public array $menu = [
    ['label' => 'Dashboard', 'href' => '/components/sidebar', 'icon' => 'mdi:view-dashboard'],
    ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
    ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
    ['label' => 'Settings', 'href' => '#settings', 'icon' => 'mdi:cog'],
];"
    >
        <div class="h-96">
            <tk:sidebar
                sticky
                stashable
            >
                <tk:sidebar.toggle
                    icon="mdi:close"
                    class="lg:hidden"
                />
                <tk:brand />
                <tk:nav
                    list
                    :items="$menu"
                />
            </tk:sidebar>

            <tk:header>
                <tk:sidebar.toggle class="lg:hidden" />
            </tk:header>

            <tk:main>Page content beside the sidebar.</tk:main>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Two sidebars" preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)] flex">
        <tk:sidebar
            name="filters"
            stashable
            aria-label="Filters"
        >
            <tk:checkbox
                name="in_stock"
                label="In stock"
            />
            <tk:checkbox
                name="on_sale"
                label="On sale"
            />
        </tk:sidebar>

        <tk:sidebar.toggle
            name="filters"
            icon="mdi:filter"
            label="Filters"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Collapsing to icons"
        preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)] flex"
        php="public array $menu = [
    ['label' => 'Dashboard', 'href' => '/components/sidebar', 'icon' => 'mdi:view-dashboard'],
    ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
    ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
    ['label' => 'Settings', 'href' => '#settings', 'icon' => 'mdi:cog'],
];"
    >
        <tk:sidebar
            collapsible
            sticky
        >
            <tk:sidebar.collapse />
            <tk:brand />
            <tk:nav
                list
                :items="$menu"
            />
            <p class="in-data-collapsed:hidden">Plan: Pro</p>
        </tk:sidebar>
    </x-showcase.example>

    <x-showcase.example
        title="Closing and following the state"
        description="`tallkit:sidebar-close` closes the drawer, and `tallkit:sidebar-state` on `window` tells the page whether it is open (below `lg`, where the sidebar is a drawer)."
        preview-class="relative flex h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public bool $helpOpen = false;"
    >
        <tk:sidebar name="help" stashable aria-label="Help" class="grid content-start gap-2 p-4 text-sm">
            <p class="font-semibold">Help</p>
            <p class="text-zinc-500">Need a hand with your orders? Write to support@acme.test.</p>
        </tk:sidebar>

        <div
            class="grid flex-1 content-start gap-3 p-6"
            x-on:tallkit:sidebar-state.window="if ($event.detail.name === 'help') $wire.helpOpen = $event.detail.opened"
        >
            <div class="flex flex-wrap gap-2">
                <tk:button size="sm" variant="outline" x-on:click="$dispatch('tallkit:sidebar-toggle', { name: 'help' })" label="Toggle help" />
                <tk:button size="sm" variant="ghost" x-on:click="$dispatch('tallkit:sidebar-close', { name: 'help' })" label="Close help" />
            </div>

            {{-- demo --}}
            <span class="text-sm text-zinc-500">Drawer opened: <strong class="text-zinc-900 dark:text-white" x-text="$wire.helpOpen ? 'yes' : 'no'"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes on the tag replace the default width and background, and `dark` switches what is inside to the dark styles; `backdrop:` reaches the backdrop behind the drawer."
        preview-class="relative flex h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <tk:sidebar name="workspace" stashable aria-label="Workspace" class="dark w-56 bg-zinc-900 p-4 text-white" backdrop:class="bg-black/70">
            <tk:nav list label="Workspace menu" :items="$menu" />
        </tk:sidebar>

        <div class="flex-1 p-6 text-sm text-zinc-500">
            <tk:sidebar.toggle name="workspace" class="lg:hidden" />
            A narrower dark sidebar.
        </div>
    </x-showcase.example>
<
</x-showcase.page>
