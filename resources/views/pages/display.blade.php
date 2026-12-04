<?php

use Livewire\Component;

new class extends Component {
    public string $total = 'R$ 10,00';

    public string $status = 'Paid';

    public array $lines = [
        ['id' => 1, 'label' => 'Subtotal', 'amount' => 'R$ 90,00'],
        ['id' => 2, 'label' => 'Shipping', 'amount' => 'R$ 10,00'],
    ];
};

?>
<x-showcase.page slug="display">
    <x-showcase.example
        title="Bound to a Livewire property"
        php="public string $total = 'R$ 10,00';

public string $status = 'Paid';"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:display
            wire:model="total"
            label="Total"
            help="Calculated from the items."
        />

        <tk:display name="status" />

        {{-- demo --}}
        <div class="flex gap-2">
            <tk:button size="sm" wire:click="$set('total', 'R$ 30,00')">Total R$ 30,00</tk:button>
            <tk:button size="sm" wire:click="$set('total', 'R$ 10,00')">Total R$ 10,00</tk:button>
            <tk:button size="sm" wire:click="$set('status', 'Refunded')">Refund</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        php="public array $lines = [
    ['id' => 1, 'label' => 'Subtotal', 'amount' => 'R$ 90,00'],
    ['id' => 2, 'label' => 'Shipping', 'amount' => 'R$ 10,00'],
];"
        preview-class="max-w-md"
    >
        <div class="grid gap-4">
            @foreach ($lines as $line)
                <tk:display
                    :label="$line['label']"
                    :value="$line['amount']"
                    wire:key="line-{{ $line['id'] }}"
                />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example title="Description and help" description="The field props work as on an input: `description` under the label, `help` under the box." preview-class="grid gap-4 max-w-md">
        <tk:display label="Order number" description="Generated when the order was placed." value="#1042" />
        <tk:display label="Customer" value="Ana Souza" help="Change it on the customer page." />
    </x-showcase.example>

    <x-showcase.example title="Prepend" description="`prepend` puts a text at the start of the box." preview-class="grid gap-4 max-w-md">
        <tk:display label="Amount" value="1.250,00" prepend="R$" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` matches the input sizes." preview-class="grid gap-4 max-w-md">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:display :$size :label="'Size '.$size" value="R$ 100,00" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Alpine binding" description="`x-model` binds to Alpine data; the box follows it in the browser." preview-class="grid gap-4 max-w-md">
        <div x-data="{ plan: 'Starter' }" class="grid gap-3">
            <tk:display label="Plan" x-model="plan" />
            <div class="flex gap-2">
                <tk:button size="sm" x-on:click="plan = 'Starter'">Starter</tk:button>
                <tk:button size="sm" x-on:click="plan = 'Team'">Team</tk:button>
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box; `display:class` reaches the `<output>` element." preview-class="grid gap-4 max-w-md">
        <tk:display label="Total" value="R$ 100,00" class="bg-zinc-50 dark:bg-white/5" display:class="font-semibold tabular-nums" />
    </x-showcase.example>
</x-showcase.page>
