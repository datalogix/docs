<?php

use Livewire\Component;

new class extends Component {
    public int $cartCount = 0;

    public array $links = [
        ['label' => 'Products', 'href' => '#products'],
        ['label' => 'Pricing', 'href' => '#pricing'],
        ['label' => 'Docs', 'href' => '#docs'],
    ];

    public function addToCart(): void
    {
        $this->cartCount++;
    }
};

?>
<x-showcase.page slug="header">
    <x-showcase.example title="Usage" preview-class="relative h-64 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        <div class="min-h-screen">
            <tk:header>
                <tk:brand />

                <tk:appearance.menu class="ms-auto" />
            </tk:header>

            <tk:main>Page content</tk:main>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Variants" description="`variant` sets the background: `subtle`, `strong`, `inverse`, `accent`, `ghost`, or a color name for a tinted bar. Outside the page grid the header is a plain block." preview-class="flex flex-col gap-3">
        @foreach (['subtle', 'strong', 'inverse', 'accent', 'ghost', 'blue'] as $variant)
            <tk:header :$variant class="rounded-lg">
                <tk:brand :logo="false" name="Acme" size="sm" />
                <span class="ms-auto text-sm">{{ $variant }}</span>
            </tk:header>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Centered content"
        preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10"
        php="public array $links = [
    ['label' => 'Products', 'href' => '#products'],
    ['label' => 'Pricing', 'href' => '#pricing'],
    ['label' => 'Docs', 'href' => '#docs'],
];"
    >
        <tk:header container="lg">
            <tk:brand />
            <tk:nav
                class="ms-auto"
                :items="$links"
            />
        </tk:header>
    </x-showcase.example>

    <x-showcase.example
        title="Always in view"
        preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
        {{-- /demo --}}
        <tk:header
            sticky
            variant="subtle"
        >
            <tk:brand />
        </tk:header>

        {{-- demo --}}
            <div class="grid gap-4 p-6">
                @foreach (range(1, 8) as $paragraph)
                    <tk:text label="Scroll down: the header stays at the top of the box while this text moves under it." />
                @endforeach
            </div>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="With Livewire state"
        description="The header is rendered again on each update, so a badge in it can show component state. Add items from the page content."
        preview-class="relative h-56 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public int $cartCount = 0;

public function addToCart(): void
{
    $this->cartCount++;
}"
    >
        <div class="h-full">
            <tk:header class="gap-2">
                <tk:brand name="Acme" size="sm" />
                <tk:button size="sm" variant="ghost" icon="mdi:cart-outline" :badge="$cartCount ?: null" class="ms-auto">Cart</tk:button>
            </tk:header>

            <tk:main id="cart-main">
                <tk:button size="sm" icon="mdi:plus" wire:click="addToCart">Add to cart</tk:button>
            </tk:main>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<header>`; with `container`, the `container:` prefix reaches the centered row." preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
        <tk:header container="sm" class="border-b border-zinc-200 dark:border-white/10" container:class="gap-4">
            <tk:brand :logo="false" name="Acme" size="sm" />
            <tk:link href="#blog" label="Blog" />
            <tk:link href="#careers" label="Careers" />
        </tk:header>
    </x-showcase.example>
</x-showcase.page>
