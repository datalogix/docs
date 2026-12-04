<?php

use Livewire\Component;

new class extends Component {
    public int $index = 0;

    public ?int $viewed = null;

    public array $images = [
        'https://picsum.photos/id/20/600/300',
        'https://picsum.photos/id/21/600/300',
    ];

    public array $banners = [
        'https://picsum.photos/id/1015/600/300',
        'https://picsum.photos/id/1016/600/300',
        'https://picsum.photos/id/1018/600/300',
    ];

    public array $productList = [];

    public function mount(): void
    {
        $this->productList = collect(range(1, 6))->map(fn (int $i) => $this->product($i))->all();
    }

    public function with(): array
    {
        return ['products' => collect($this->productList)->map(fn (array $product) => (object) $product)];
    }

    public function addProduct(): void
    {
        $this->productList[] = $this->product(count($this->productList) + 1);
    }

    public function trackView(int $index): void
    {
        $this->viewed = $index;
    }

    protected function product(int $i): array
    {
        return ['id' => $i, 'name' => 'Product '.$i, 'image_url' => 'https://picsum.photos/id/'.(20 + $i).'/400/300'];
    }
};

?>
<x-showcase.page slug="carousel">
    <x-showcase.example title="Slides with content" preview-class="grid gap-4 max-w-xl">
        <tk:carousel label="Highlights">
            <tk:carousel.slide
                src="https://picsum.photos/id/10/600/300"
                alt="Mountains at dawn"
                position="bottom"
            >
                <h3 class="text-xl font-semibold">Mountains</h3>
                <a href="#slides-with-content">See more</a>
            </tk:carousel.slide>

            <tk:carousel.slide
                src="https://picsum.photos/id/11/600/300"
                alt="A quiet lake"
                position="below"
                content="A quiet lake"
            />

            <tk:carousel.slide content="No image, just text" />
        </tk:carousel>
    </x-showcase.example>

    <x-showcase.example
        title="Several per view, from data"
        php="public array $productList = [
    ['id' => 1, 'name' => 'Product 1', 'image_url' => 'https://picsum.photos/id/21/400/300'],
    // ...
];

public function with(): array
{
    return ['products' => collect($this->productList)->map(fn (array $product) => (object) $product)];
}

public function addProduct(): void
{
    // ...
}"
        preview-class="grid gap-4"
    >
        <tk:carousel
            per-view="3"
            gap="4"
            advance="page"
            :wrap="false"
        >
            @foreach ($products as $product)
                <tk:carousel.slide
                    :src="$product->image_url"
                    :alt="$product->name"
                    position="below"
                    wire:key="product-{{ $product->id }}"
                >
                    {{ $product->name }}
                </tk:carousel.slide>
            @endforeach
        </tk:carousel>

        {{-- demo --}}
        <div>
            <tk:button size="sm" icon="mdi:plus" wire:click="addProduct">Add product</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Binding the current slide"
        php="public int $index = 0;

public array $images = [
    'https://picsum.photos/id/20/600/300',
    'https://picsum.photos/id/21/600/300',
];"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:carousel
            wire:model.live="index"
            :slides="$images"
            thumbnails
        />

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <tk:button size="sm" wire:click="$set('index', 0)">Back to the first</tk:button>
            <span class="text-sm text-zinc-500">Index: <strong class="text-zinc-900 dark:text-white">{{ $index }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Autoplay"
        php="public array $banners = [
    'https://picsum.photos/id/1015/600/300',
    'https://picsum.photos/id/1016/600/300',
    'https://picsum.photos/id/1018/600/300',
];"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:carousel
            autoplay
            interval="4000"
            progress="overlay"
            fade
            label="News"
            :slides="$banners"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Controls outside the carousel"
        php="public array $images = [
    'https://picsum.photos/id/20/600/300',
    'https://picsum.photos/id/21/600/300',
];"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:carousel
            name="gallery"
            :arrows="false"
            :indicators="false"
            :slides="$images"
        />

        <tk:carousel.controls
            name="gallery"
            position="outside"
        />
    </x-showcase.example>

    <x-showcase.example title="Driving it from Alpine" preview-class="grid gap-4 max-w-xl">
        <tk:carousel :arrows="false" :wrap="false" label="Onboarding">
            @foreach (['Create a project' => 'mdi:folder-plus', 'Invite your team' => 'mdi:account-multiple-plus', 'Ship it' => 'mdi:rocket-launch'] as $step => $icon)
                <tk:carousel.slide wire:key="step-{{ $loop->index }}">
                    <div class="grid justify-items-center gap-3 py-10 text-center">
                        <tk:icon :name="$icon" size="2xl" />
                        <h3 class="text-lg font-semibold">{{ $step }}</h3>
                        <div class="flex gap-2">
                            @unless ($loop->first)
                                <tk:button size="sm" variant="ghost" x-on:click="prev()">Back</tk:button>
                            @endunless
                            @if ($loop->last)
                                <tk:button size="sm" variant="primary" x-on:click="goTo(0)">Start over</tk:button>
                            @else
                                <tk:button size="sm" variant="primary" x-on:click="next()">Next</tk:button>
                            @endif
                        </div>
                    </div>
                </tk:carousel.slide>
            @endforeach
        </tk:carousel>
    </x-showcase.example>

    <x-showcase.example title="Arrows and indicators" description="`arrows-position` puts the arrows half outside (`overlap`) or in a row under the slides (`outside`); `indicators='counter'` shows a 2 / 3 counter; `color` paints the active dot." preview-class="grid gap-8 max-w-xl px-6">
        <tk:carousel arrows-position="overlap" color="red" :slides="$banners" />
        <tk:carousel arrows-position="outside" indicators="counter" :slides="$banners" />
    </x-showcase.example>

    <x-showcase.example
        title="Changed event"
        description="`changed` fires on the tag with `$event.detail.index` when the user moves the carousel; here it calls a Livewire action."
        php="public ?int $viewed = null;

public function trackView(int $index): void
{
    $this->viewed = $index;
}"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:carousel x-on:changed="$wire.trackView($event.detail.index)" :slides="$banners" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last viewed: <strong class="text-zinc-900 dark:text-white">{{ $viewed ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the viewport; prefixes reach the inner parts: `container:` the root, `slide:image:` each image, `arrows:prev:` and `arrows:next:` the buttons." preview-class="grid gap-4">
        <tk:carousel
            class="rounded-xl"
            container:class="max-w-2xl mx-auto"
            slide:image:class="aspect-video"
            arrows:prev:tooltip="Back"
            arrows:next:tooltip="Forward"
            :slides="$banners"
        />
    </x-showcase.example>
</x-showcase.page>
