<?php

use Livewire\Component;

new class extends Component {
    public array $billing = [
        'zipcode' => '',
        'address' => '',
        'number' => '',
        'complement' => '',
        'neighborhood' => '',
        'city' => '',
        'state' => '',
    ];

    public array $form = [
        'zipcode' => '',
        'street' => '',
        'number' => '',
        'complement' => '',
        'district' => '',
        'city' => '',
        'state' => '',
    ];

    public ?string $shippingQuote = null;

    public function with(): array
    {
        return ['order' => (object) [
            'id' => 1042,
            'shipping' => ['zipcode' => '01001000', 'address' => 'Praça da Sé', 'number' => '100', 'neighborhood' => 'Sé', 'city' => 'São Paulo', 'state' => 'SP'],
        ]];
    }

    public function quoteShipping(string $zipcode): void
    {
        $this->shippingQuote = str_starts_with($zipcode, '0') ? 'R$ 12,90' : 'R$ 24,50';
    }
};

?>
<x-showcase.page slug="address">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4"
        php="public array $billing = [
    'zipcode' => '',
    'address' => '',
    'number' => '',
    'complement' => '',
    'neighborhood' => '',
    'city' => '',
    'state' => '',
];"
    >
        <tk:address.form
            name="billing"
            title="Billing address"
            required
        />

        {{-- demo --}}
        <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-white/5" x-text="JSON.stringify($wire.billing, null, 2)"></pre>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Fields bound one by one"
        preview-class="grid gap-4"
        php="public array $form = [
    'zipcode' => '',
    'street' => '',
    'number' => '',
    'complement' => '',
    'district' => '',
    'city' => '',
    'state' => '',
];"
    >
        <tk:address.form
            zipcode:wire:model="form.zipcode"
            address:wire:model="form.street"
            number:wire:model="form.number"
            complement:wire:model="form.complement"
            neighborhood:wire:model="form.district"
            city:wire:model="form.city"
            state:wire:model="form.state"
        />

        {{-- demo --}}
        <pre class="overflow-x-auto rounded-lg bg-zinc-100 p-3 text-xs dark:bg-white/5" x-text="JSON.stringify($wire.form, null, 2)"></pre>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Showing an address"
        preview-class="grid gap-4"
        php="public function with(): array
{
    return ['order' => (object) [
        'id' => 1042,
        'shipping' => ['zipcode' => '01001000', 'address' => 'Praça da Sé', 'number' => '100', 'neighborhood' => 'Sé', 'city' => 'São Paulo', 'state' => 'SP'],
    ]];
}"
    >
        <tk:address :data="$order->shipping" />

        <tk:address
            zipcode="01001000"
            address="Praça da Sé"
            number="100"
            neighborhood="Sé"
            city="São Paulo"
            state="SP"
            inline
        />
    </x-showcase.example>

    <x-showcase.example
        title="State as a select"
        description="`state:options` turns the state into a select, `description` goes under the title and `size` sets the size of the inputs."
        preview-class="grid gap-4"
    >
        <tk:address.form
            name="shipping"
            title="Shipping address"
            description="Where we deliver your order."
            card
            size="sm"
            :state:options="['SP' => 'São Paulo', 'RJ' => 'Rio de Janeiro', 'MG' => 'Minas Gerais', 'PR' => 'Paraná']"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Without lookup"
        description="`lookup` set to `false` turns the zipcode lookup off and leaves plain inputs."
        preview-class="grid gap-4"
    >
        <tk:address.form name="manual" title="Address" :lookup="false" />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`loading`, `loaded` and `error` fire on the tag. Here `loaded` calls a Livewire action with the zipcode; listen to `error` with `x-on:error`, since `@error` is a Blade directive."
        preview-class="grid gap-4"
        php="public ?string $shippingQuote = null;

public function quoteShipping(string $zipcode): void
{
    $this->shippingQuote = str_starts_with($zipcode, '0') ? 'R$ 12,90' : 'R$ 24,50';
}"
    >
        <div x-data="{ status: 'Type a zipcode' }" class="grid gap-3">
            <tk:address.form
                name="quote"
                title="Shipping quote"
                x-on:loading="status = 'Looking up ' + $event.detail.zipcode + '...'"
                x-on:loaded="status = 'Found ' + $event.detail.data.localidade; $wire.quoteShipping($event.detail.zipcode)"
                x-on:error="status = $event.detail.error.name === 'NotFoundError' ? 'Zipcode not found' : 'Lookup failed'"
            />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                <span x-text="status"></span>
                @if ($shippingQuote)
                    · Shipping: <strong class="text-zinc-900 dark:text-white">{{ $shippingQuote }}</strong>
                @endif
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Address without icon"
        description="`icon` set to `false` removes the map marker; `size` and `variant` style the text."
        preview-class="grid gap-4"
    >
        <tk:address :icon="false" size="sm" variant="subtle" city="Belo Horizonte" state="MG" />
    </x-showcase.example>

    <x-showcase.example
        title="Fields only"
        description="`tk:address.fields` renders the inputs alone, with no lookup and no group around them, to place them in a layout of your own."
        preview-class="grid gap-4"
    >
        <div class="rounded-lg border border-zinc-200 p-4 dark:border-white/10">
            <tk:address.fields name="warehouse" size="sm" />
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Prefix any `tk:input` attribute with the field name to reach that input (`zipcode:label`, `number:placeholder`...); `error:` reaches the not-found message."
        preview-class="grid gap-4"
    >
        <tk:address.form
            name="custom"
            title="Pickup point"
            zipcode:label="CEP"
            zipcode:help="Only numbers."
            number:placeholder="No number? Type S/N"
            complement:placeholder="Apartment, block..."
            error:class="font-medium"
        />
    </x-showcase.example>
</x-showcase.page>
