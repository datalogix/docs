<?php

use Livewire\Component;

new class extends Component {
    public float $price = 1234.5;

    public int $cents = 1999;

    public ?string $shipping = null;

    public ?string $discount = '15.5';
};

?>
<x-showcase.page slug="money">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public float $price = 1234.5;"
    >
        <tk:money
            wire:model="price"
            label="Price"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$price: <strong class="font-mono text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.price)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Other currencies"
        description="`GBP` takes the `£` symbol and `JPY` has no decimals."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:money name="budget" label="Budget (GBP)" currency="GBP" />
        <tk:money name="yen_price" label="Price (JPY)" currency="JPY" />
    </x-showcase.example>

    <x-showcase.example
        title="Amounts in cents"
        preview-class="grid gap-4 max-w-md"
        php="public int $cents = 1999;"
    >
        <tk:money
            wire:model="cents"
            currency="USD"
            as="cents"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$cents: <strong class="font-mono text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.cents)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Custom format"
        description="`symbol`, `delimiter`, `thousands` and `precision` override what the currency sets; `prepend` and `append` replace the content around the amount."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:money name="fuel_price" label="Fuel price per liter" currency="USD" precision="3" />
        <tk:money name="fee" label="Fee (CHF)" symbol="CHF" delimiter="." thousands="'" />
        <tk:money name="donation" label="Donation" currency="EUR" prepend="Total" append="EUR" />
    </x-showcase.example>

    <x-showcase.example
        title="With input props"
        description="It is a `tk:input`, so `help`, `size` and `clearable` work as usual."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:money wire:model="shipping" label="Shipping" currency="USD" help="Leave empty for free shipping." clearable />
        <tk:money wire:model="discount" label="Discount" currency="USD" size="lg" />
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the box and `input:class` to the `<input>`, here right-aligned with tabular numbers."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:money name="invoice_total" label="Invoice total" currency="USD" class="max-w-48" input:class="text-end tabular-nums" />
    </x-showcase.example>
</x-showcase.page>
