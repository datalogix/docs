<?php

use Illuminate\Support\Fluent;
use Livewire\Component;

new class extends Component {
    public array $payload = [
        'event' => 'invoice.paid',
        'url' => 'https://example.com/invoices/3310',
        'attempts' => 1,
        'delivered' => true,
    ];

    public bool $loaded = false;

    public function with(): array
    {
        return ['order' => new Fluent([
            'id' => 1042,
            'status' => 'paid',
            'total' => 129.9,
            'gift' => false,
            'customer' => ['name' => 'Anna Becker', 'email' => 'anna@example.com'],
            'items' => [
                ['sku' => 'TSH-001', 'name' => 'T-shirt', 'quantity' => 2],
                ['sku' => 'MUG-014', 'name' => 'Coffee mug', 'quantity' => 1],
            ],
            'coupon' => null,
        ])];
    }

    public function markLoaded(): void
    {
        $this->loaded = true;
    }
};

?>
<x-showcase.page slug="pretty-print-json">
    <x-showcase.example
        title="Usage"
        php="public function with(): array
{
    return ['order' => new Fluent([
        'id' => 1042,
        'status' => 'paid',
        'total' => 129.9,
        'gift' => false,
        'customer' => ['name' => 'Anna Becker', 'email' => 'anna@example.com'],
        'items' => [
            ['sku' => 'TSH-001', 'name' => 'T-shirt', 'quantity' => 2],
            ['sku' => 'MUG-014', 'name' => 'Coffee mug', 'quantity' => 1],
        ],
        'coupon' => null,
    ])];
}"
        preview-class="grid gap-4"
    >
        <tk:pretty-print-json :data="$order->toArray()" />
    </x-showcase.example>

    <x-showcase.example
        title="Library options"
        php="public array $payload = [
    'event' => 'invoice.paid',
    'url' => 'https://example.com/invoices/3310',
    'attempts' => 1,
    'delivered' => true,
];"
        preview-class="grid gap-4"
    >
        <tk:pretty-print-json
            :data="$payload"
            :options="['quoteKeys' => true, 'trailingCommas' => false]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Line numbers and links"
        description="`lineNumbers` numbers the lines and `linkUrls` turns the URLs in strings into links."
        php="public array $payload = [
    'event' => 'invoice.paid',
    'url' => 'https://example.com/invoices/3310',
    'attempts' => 1,
    'delivered' => true,
];"
        preview-class="grid gap-4"
    >
        <tk:pretty-print-json :data="$payload" :options="['lineNumbers' => true, 'linkUrls' => true]" />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`started`, `completed` and `failed` fire on the wrapper and are listened to with the `loadable:` prefix."
        php="public bool $loaded = false;

public function markLoaded(): void
{
    $this->loaded = true;
}"
        preview-class="grid gap-3"
    >
        <tk:pretty-print-json :data="['ok' => true]" loadable:x-on:completed="$wire.markLoaded()" />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">
            Loaded: <strong class="text-zinc-900 dark:text-white" x-text="$wire.loaded ? 'yes' : 'no'"></strong>
        </span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<pre>`: limit its height and let it scroll for long payloads. The wrapper and spinner take the `loadable:` prefixes."
        preview-class="grid gap-4"
    >
        <tk:pretty-print-json
            :data="$order->toArray()"
            class="max-h-48 overflow-auto rounded-lg bg-zinc-50 p-4 text-xs dark:bg-white/5"
        />
    </x-showcase.example>
</x-showcase.page>
