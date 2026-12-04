<?php

use Livewire\Component;

new class extends Component {
    public string $bio = 'Product designer in São Paulo.'.PHP_EOL.'Loves typography.';

    public array $payments = [
        ['id' => 1, 'customer' => 'Ana Souza', 'amount' => '$ 120.00', 'status' => 'paid'],
        ['id' => 2, 'customer' => 'Bruno Lima', 'amount' => '$ 89.90', 'status' => 'failed'],
        ['id' => 3, 'customer' => 'Carla Mendes', 'amount' => '$ 45.00', 'status' => 'pending'],
    ];

    public function with(): array
    {
        return ['user' => (object) ['email' => 'ana.souza@example.com']];
    }
};

?>
<x-showcase.page slug="text">
    <x-showcase.example
        title="Inside other markup"
        php="public function with(): array
{
    return ['user' => (object) ['email' => 'ana.souza@example.com']];
}"
    >
        <tk:text
            as="span"
            size="xs"
        >
            {{ $user->email }}
        </tk:text>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the font and icon size, from `xs` to `3xl`." preview-class="grid gap-2">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:text :$size :label="'The quick brown fox · ' . $size" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Scale" description="`scale` moves the font size one or two steps from `size` (`smallest`, `small`, `large`, `largest`)." preview-class="grid gap-2">
        @foreach (['smallest', 'small', 'large', 'largest'] as $scale)
            <tk:text :$scale :label="ucfirst($scale)" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Accent and other colors" description="The `accent` variant follows the theme accent; `color` takes any palette color and wins over `variant`." preview-class="grid gap-2">
        <tk:text variant="accent" label="Accent text" />
        <tk:text color="green" icon="mdi:check-circle" label="Payment received." />
    </x-showcase.example>

    <x-showcase.example title="Icons, badges and info" description="The element props work on text: `icon`, `badge`, `suffix`, and `info` for a help icon with a tooltip." preview-class="grid gap-2">
        <tk:text icon="mdi:map-marker" label="São Paulo, Brazil" />
        <tk:text badge="New" label="Weekly report" />
        <tk:text label="Storage used" suffix="4.2 GB of 10 GB" />
        <tk:text label="Billing email" info="Invoices and receipts go to this address." />
    </x-showcase.example>

    <x-showcase.example
        title="Bound text"
        description="The text follows Livewire state and keeps the line breaks of the label. Type in the textarea to update it."
        preview-class="grid gap-4 max-w-md"
        php="public string $bio = 'Product designer in São Paulo.'.PHP_EOL.'Loves typography.';"
    >
        <tk:textarea wire:model.live="bio" label="Bio" rows="3" />
        <tk:text variant="subtle" :label="$bio" />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        description="One line per payment, with a color picked from its status. `as=span` renders the amount inline."
        preview-class="grid gap-2 max-w-md"
        php="public array $payments = [
    ['id' => 1, 'customer' => 'Ana Souza', 'amount' => '$ 120.00', 'status' => 'paid'],
    ['id' => 2, 'customer' => 'Bruno Lima', 'amount' => '$ 89.90', 'status' => 'failed'],
    ['id' => 3, 'customer' => 'Carla Mendes', 'amount' => '$ 45.00', 'status' => 'pending'],
];"
    >
        @foreach ($payments as $payment)
            <tk:text
                :color="['paid' => 'green', 'failed' => 'red', 'pending' => 'amber'][$payment['status']]"
                :icon="['paid' => 'mdi:check-circle', 'failed' => 'mdi:close-circle', 'pending' => 'mdi:clock-outline'][$payment['status']]"
                wire:key="payment-{{ $payment['id'] }}"
            >
                {{ $payment['customer'] }} · <tk:text as="span" size="sm" weight>{{ $payment['amount'] }}</tk:text>
            </tk:text>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the element; the parts take the prefixes of the element props (`icon:`, `badge:`...)." preview-class="grid gap-2">
        <tk:text label="Draft" icon="mdi:pencil" class="italic" icon:class="text-amber-500" />
    </x-showcase.example>
</x-showcase.page>
