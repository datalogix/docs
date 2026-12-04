<?php

use Livewire\Component;

new class extends Component {
    public array $links = [
        ['label' => 'Dashboard', 'href' => '/components/nav', 'icon' => 'mdi:view-dashboard'],
        ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
        ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
        ['label' => 'Reports', 'href' => '#reports', 'icon' => 'mdi:chart-bar'],
    ];

    public array $tabs = [
        ['label' => 'Overview', 'href' => '/components/nav'],
        ['label' => 'Orders', 'href' => '#orders'],
        ['label' => 'Invoices', 'href' => '#invoices'],
    ];

    public string $section = 'overview';

    public int $reportsLoaded = 0;

    public function loadReports(): void
    {
        $this->reportsLoaded++;
    }
};

?>
<x-showcase.page slug="nav">
    <x-showcase.example title="Usage">
        <tk:nav
            label="Main menu"
            :items="[
                ['label' => 'Dashboard', 'href' => '/components/nav', 'icon' => 'mdi:view-dashboard'],
                ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
                ['label' => 'Customers', 'href' => '#customers', 'icon' => 'mdi:account-group'],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example title="In a sidebar" preview-class="grid max-w-64 gap-4">
        <tk:nav
            list
            label="Main menu"
        >
            <tk:nav.item
                href="/components/nav"
                icon="mdi:view-dashboard"
                label="Dashboard"
            />

            <tk:nav.group label="Sales">
                <tk:nav.item
                    href="#orders"
                    label="Orders"
                />
                <tk:nav.item
                    href="#invoices"
                    label="Invoices"
                />
            </tk:nav.group>

            <tk:nav.group
                label="Settings"
                expandable
                :expanded="request()->is('settings/*')"
            >
                <tk:nav.item
                    href="#settings-profile"
                    label="Profile"
                />
                <tk:nav.item
                    href="#settings-team"
                    label="Team"
                />
            </tk:nav.group>
        </tk:nav>
    </x-showcase.example>

    <x-showcase.example
        title="Indicator styles"
        preview-class="grid gap-6"
        php="public array $tabs = [
    ['label' => 'Overview', 'href' => '/components/nav'],
    ['label' => 'Orders', 'href' => '#orders'],
    ['label' => 'Invoices', 'href' => '#invoices'],
];

public array $links = [
    ['label' => 'Dashboard', 'href' => '/components/nav', 'icon' => 'mdi:view-dashboard'],
    ['label' => 'Orders', 'href' => '#orders', 'icon' => 'mdi:cart', 'badge' => 3],
    // ...
];"
    >
        <tk:nav
            indicator="line-bottom"
            :items="$tabs"
        />
        <tk:nav
            list
            indicator="line-left"
            :items="$links"
            class="max-w-64"
        />
        <tk:nav
            :items="$links"
            :indicator="false"
        />
    </x-showcase.example>

    <x-showcase.example title="A dropdown inside the nav">
        <tk:nav>
            <tk:nav.item
                href="/"
                label="Home"
            />

            <tk:nav.menu
                label="Products"
                :items="[
                    ['label' => 'Analytics', 'href' => '#products-analytics'],
                    ['label' => 'Automation', 'href' => '#products-automation'],
                ]"
            />
        </tk:nav>
    </x-showcase.example>

    <x-showcase.example title="Items in the slot" description="`tk:nav.item` takes the element props (`icon`, `badge`, `iconDot`...). An item without a label is square, for an icon-only link.">
        <tk:nav label="Account">
            <tk:nav.item href="#inbox" icon="mdi:inbox" label="Inbox" badge="12" />
            <tk:nav.item href="/components/nav" icon="mdi:file-document-edit" label="Drafts" />
            <tk:nav.item href="#sent" icon="mdi:send" label="Sent" />
            <tk:nav.item href="#settings" icon="mdi:cog" aria-label="Settings" />
        </tk:nav>
    </x-showcase.example>

    <x-showcase.example title="Line on top" description="In a row, `line-top` draws the line above the current item instead of under it.">
        <tk:nav indicator="line-top" label="Top line" :items="$links" />
    </x-showcase.example>

    <x-showcase.example title="Accent and sizes" description='`variant="accent"` colors the current item with the accent color; `size` goes from `xs` to `3xl` and is inherited by the items.' preview-class="grid gap-6">
        <tk:nav variant="accent" label="Accent" :items="$links" />

        @foreach (['xs', 'sm', 'lg'] as $size)
            <tk:nav :$size :label="'Size '.$size" :items="$links" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Scrollable" description="In a row, `scrollable` scrolls the items horizontally when they do not fit." preview-class="grid max-w-sm">
        <tk:nav scrollable indicator="line-bottom" label="Months">
            @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September'] as $month)
                <tk:nav.item :href="$month === 'March' ? '/components/nav' : '#'.strtolower($month)" :label="$month" />
            @endforeach
        </tk:nav>
    </x-showcase.example>

    <x-showcase.example
        title="With Livewire"
        description="Items with `action` are buttons that switch a section without leaving the page; `current` follows the bound value. An expandable group fires `opened` and `closed`."
        php="public string $section = 'overview';

public int $reportsLoaded = 0;

public function loadReports(): void
{
    $this->reportsLoaded++;
}"
        preview-class="grid gap-4"
    >
        <tk:nav indicator="line-bottom" label="Customer sections">
            @foreach (['overview' => 'Overview', 'orders' => 'Orders', 'invoices' => 'Invoices'] as $key => $label)
                <tk:nav.item wire:key="section-{{ $key }}" action="$set('section', '{{ $key }}')" :current="$section === $key" :$label />
            @endforeach
        </tk:nav>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Section: <strong class="text-zinc-900 dark:text-white">{{ $section }}</strong></span>
        {{-- /demo --}}

        <tk:nav list label="Reports menu" class="max-w-64">
            <tk:nav.group label="Reports" expandable :expanded="false" x-on:opened="$wire.loadReports()">
                <tk:nav.item href="#sales" label="Sales" />
                <tk:nav.item href="#stock" label="Stock" />
            </tk:nav.group>
        </tk:nav>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Reports opened: <strong class="text-zinc-900 dark:text-white">{{ $reportsLoaded }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<nav>`; `item:` reaches each item from `items` and `indicator:` the sliding highlight." preview-class="grid max-w-64">
        <tk:nav list label="Styled menu" :items="$links" class="gap-1" item:class="rounded-full" indicator:class="rounded-full bg-blue-500/10" />
    </x-showcase.example>
<
</x-showcase.page>
