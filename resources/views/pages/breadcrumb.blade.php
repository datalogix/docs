<?php

use Livewire\Component;

new class extends Component {
    public array $crumbs = [
        ['title' => 'Home', 'url' => '/'],
        ['title' => 'Orders', 'url' => '#orders'],
        ['title' => 'Order #1042', 'url' => '#order-1042'],
    ];

    public string $folder = 'Invoices';

    public function open(string $folder): void
    {
        $this->folder = $folder;
    }
};

?>
<x-showcase.page slug="breadcrumb">
    <x-showcase.example title="Usage">
        <tk:breadcrumb>
            <tk:breadcrumb.item href="/">Home</tk:breadcrumb.item>
            <tk:breadcrumb.item href="#orders">Orders</tk:breadcrumb.item>
            <tk:breadcrumb.item aria-current="page">Order #1042</tk:breadcrumb.item>
        </tk:breadcrumb>
    </x-showcase.example>

    <x-showcase.example title="From an array">
        <tk:breadcrumb
            :items="[
                ['label' => 'Home', 'href' => '/', 'icon' => 'mdi:home'],
                ['label' => 'Orders', 'href' => '#orders'],
                'Order #1042',
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        php="public array $crumbs = [
    ['title' => 'Home', 'url' => '/'],
    ['title' => 'Orders', 'url' => '#orders'],
    ['title' => 'Order #1042', 'url' => '#order-1042'],
];"
    >
        <tk:breadcrumb>
            @foreach ($crumbs as $crumb)
                <tk:breadcrumb.item
                    :href="$loop->last ? null : $crumb['url']"
                    :aria-current="$loop->last ? 'page' : null"
                >
                    {{ $crumb['title'] }}
                </tk:breadcrumb.item>
            @endforeach
        </tk:breadcrumb>
    </x-showcase.example>

    <x-showcase.example title="Separator">
        <tk:breadcrumb separator="slash">
            <tk:breadcrumb.item href="/">Home</tk:breadcrumb.item>
            <tk:breadcrumb.item href="/docs">
                Docs
                <x-slot:separator>·</x-slot:separator>
            </tk:breadcrumb.item>
            <tk:breadcrumb.item href="/docs/installation">Install</tk:breadcrumb.item>
        </tk:breadcrumb>
    </x-showcase.example>

    <x-showcase.example title="Icons and custom content">
        <tk:breadcrumb>
            <tk:breadcrumb.item
                href="/"
                icon="mdi:home"
                aria-label="Home"
            />
            <tk:breadcrumb.item
                href="#orders"
                label="Orders"
                badge="12"
            />
            <tk:breadcrumb.item>
                <a
                    href="#order-1042"
                    class="underline"
                >
                    Order #1042
                </a>
            </tk:breadcrumb.item>
        </tk:breadcrumb>
    </x-showcase.example>

    <x-showcase.example title="Any icon as separator" description="`separator` takes any icon name, not only `slash`.">
        <tk:breadcrumb separator="mdi:circle-small" :items="['Home', 'Settings', 'Billing']" />
    </x-showcase.example>

    <x-showcase.example title="Sizes and scale" description="`size` sets the font size and the size of icons and separators, from `xs` to `3xl`; `scale` moves only the font one or two steps." preview-class="grid gap-4">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:breadcrumb :$size :items="[['label' => 'Home', 'href' => '/', 'icon' => 'mdi:home'], ['label' => 'Orders', 'href' => '#orders'], 'Order #1042']" />
        @endforeach

        <tk:breadcrumb size="lg" scale="smallest" :items="[['label' => 'Home', 'href' => '/', 'icon' => 'mdi:home'], ['label' => 'Orders', 'href' => '#orders'], 'Scale smallest']" />
    </x-showcase.example>

    <x-showcase.example
        title="Buttons instead of links"
        description="With `action` (a Livewire method) an item is a button, here to move through folders without leaving the page. `current` marks the open folder."
        php="public string $folder = 'Invoices';

public function open(string $folder): void
{
    $this->folder = $folder;
}"
    >
        <tk:breadcrumb>
            @foreach (['Documents', 'Finance', 'Invoices'] as $name)
                <tk:breadcrumb.item wire:key="folder-{{ $name }}" action="open('{{ $name }}')" :current="$folder === $name" icon="mdi:folder">
                    {{ $name }}
                </tk:breadcrumb.item>
            @endforeach
        </tk:breadcrumb>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Open folder: <strong class="text-zinc-900 dark:text-white">{{ $folder }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Long labels" description="A label that does not fit is cut with an ellipsis, keeping the separators and the other items visible.">
        <div class="w-80 max-w-full">
            <tk:breadcrumb :items="[['label' => 'Home', 'href' => '/'], ['label' => 'Quarterly revenue report for the European region', 'href' => '#reports'], 'Summary']" />
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<nav>`; `list:` reaches the `<ol>` and `item:` every item from `items`, with the item prefixes (`item:separator:class`).">
        <tk:breadcrumb
            list:class="gap-x-1"
            item:class="hover:underline"
            item:separator:class="text-blue-400"
            :items="[['label' => 'Home', 'href' => '/'], ['label' => 'Orders', 'href' => '#orders'], 'Order #1042']"
        />
    </x-showcase.example>
<
</x-showcase.page>
