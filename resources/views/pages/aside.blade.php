<?php

use Livewire\Component;

new class extends Component {
    public array $cart = [
        ['name' => 'Mechanical keyboard', 'price' => 89.9],
        ['name' => 'USB-C hub', 'price' => 34.5],
    ];

    public function addItem(): void
    {
        $this->cart[] = ['name' => 'Laptop stand', 'price' => 42.0];
    }
};

?>
<x-showcase.page slug="aside">
    {{-- The doc's layouts fill the screen: each one sits in a box that stands in for the browser window. --}}
    <x-showcase.example title="Usage" preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        {{-- demo --}}
        <div class="h-full overflow-y-auto">
        {{-- /demo --}}
        <div class="min-h-screen">
            <tk:header>Acme</tk:header>

            <tk:main>Article content</tk:main>

            <tk:aside aria-label="Related">Related articles</tk:aside>
        </div>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sticky" preview-class="relative h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <div class="min-h-screen">
            <tk:header sticky>Acme</tk:header>

            <tk:main>Article content</tk:main>

            <tk:aside
                sticky
                aria-label="On this page"
            >
                <a href="#install">Install</a>
                <a href="#usage">Usage</a>
            </tk:aside>
        </div>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    {{-- sidebar:name keeps this layout's sidebar apart from the other layouts of the site (it is persisted across wire:navigate). --}}
    <x-showcase.example title="Inside a layout" preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <tk:layout.sidebar
            aside:aria-label="Related"
            aside:class="w-80"
            sidebar:name="aside-demo"
            sidebar-open:name="aside-demo"
            sidebar-close:name="aside-demo"
        >
            Page content

            <x-slot:aside>Related articles</x-slot:aside>
        </tk:layout.sidebar>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Order summary"
        description="The aside is rendered again with the rest of the component, so it can sum Livewire state. Add an item from the main content."
        preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public array $cart = [
    ['name' => 'Mechanical keyboard', 'price' => 89.9],
    ['name' => 'USB-C hub', 'price' => 34.5],
];

public function addItem(): void
{
    $this->cart[] = ['name' => 'Laptop stand', 'price' => 42.0];
}"
    >
        <div class="h-full">
            <tk:main id="cart-main" class="grid content-start gap-3">
                <tk:heading level="3" label="Cart" />

                @foreach ($cart as $item)
                    <tk:content size="sm" icon="mdi:package-variant" :title="$item['name']" wire:key="cart-{{ $loop->index }}">
                        <x-slot:actions>
                            <tk:text size="sm">$ {{ number_format($item['price'], 2) }}</tk:text>
                        </x-slot:actions>
                    </tk:content>
                @endforeach

                <div>
                    <tk:button size="sm" icon="mdi:plus" wire:click="addItem">Add laptop stand</tk:button>
                </div>
            </tk:main>

            <tk:aside aria-label="Order summary" class="grid content-start gap-2">
                <tk:text size="sm" variant="subtle" label="Order summary" />
                <tk:text size="sm">{{ count($cart) }} items</tk:text>
                <tk:text size="xl" weight variant="strong">$ {{ number_format(array_sum(array_column($cart, 'price')), 2) }}</tk:text>
            </tk:aside>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Outside the page grid"
        description="When the aside is not a sibling of `tk:main` it renders in the normal flow, as a bordered box."
        preview-class="grid max-w-md gap-4"
    >
        <tk:aside aria-label="Tip" class="w-auto">
            <tk:text icon="mdi:lightbulb-outline" label="Tip: press / to search the documentation." />
        </tk:aside>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes and attributes go to the `<aside>`. A width class replaces the default `w-64`; below `lg` the aside is always full width."
        preview-class="relative h-56 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <div class="h-full">
            <tk:main id="custom-main">Article content</tk:main>

            <tk:aside aria-label="Related" class="w-80 bg-zinc-50 dark:bg-zinc-900">Related articles</tk:aside>
        </div>
    </x-showcase.example>
</x-showcase.page>
