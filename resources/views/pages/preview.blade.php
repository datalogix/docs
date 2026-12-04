<?php

use Livewire\Component;

new class extends Component {
    public bool $notify = true;

    public string $checkout = '';

    public function mount(): void
    {
        $this->checkout = implode("\n", [
            '<'.'?php',
            '',
            'use App\Models\Order;',
            'use Livewire\Component;',
            '',
            'new class extends Component {',
            '    public Order $order;',
            '',
            '    public bool $placed = false;',
            '',
            '    public function placeOrder(): void',
            '    {',
            '        $this->authorize(\'update\', $this->order);',
            '',
            '        $this->order->update([',
            '            \'status\' => \'placed\',',
            '            \'placed_at\' => now(),',
            '        ]);',
            '',
            '        $this->placed = true;',
            '    }',
            '};',
            '',
            '?'.'>',
            '',
            '<div class="grid gap-4">',
            '    <tk:heading>Order {{ $order->number }}</tk:heading>',
            '',
            '    <tk:text>{{ $order->items_count }} items, {{ $order->total }}</tk:text>',
            '',
            '    @if ($placed)',
            '        <tk:alert color="green">Your order was placed.</tk:alert>',
            '    @else',
            '        <tk:button',
            '            variant="primary"',
            '            icon="mdi:cart-check"',
            '            wire:click="placeOrder"',
            '        >',
            '            Place order',
            '        </tk:button>',
            '    @endif',
            '</div>',
        ]);
    }
};

?>
<x-showcase.page slug="preview">
    <x-showcase.example title="Parts only for the example" preview-class="grid" php="public bool $notify = true;">
        <tk:preview>
            <tk:switch
                wire:model.live="notify"
                label="Email notifications"
            />

            {{-- demo --}}
            <p>notify: {{ $notify ? 'true' : 'false' }}</p>
            {{-- /demo --}}
        </tk:preview>
    </x-showcase.example>

    <x-showcase.example title="Code of your own" preview-class="grid" php="public string $checkout = ''; // the file of the checkout component">
        <tk:preview
            :code="$checkout"
            language="php-template"
            title="checkout.blade.php"
            max-lines="30"
        >
            <tk:button
                variant="primary"
                icon="mdi:cart-check"
            >
                Place order
            </tk:button>
        </tk:preview>
    </x-showcase.example>
</x-showcase.page>
