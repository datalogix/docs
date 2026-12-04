<?php

use Livewire\Component;

new class extends Component {
    public array $price = ['from' => null, 'to' => null];

    public array $budget = ['from' => null, 'to' => null];
};

?>
<x-showcase.page slug="range">
    <x-showcase.example
        title="Usage"
        php="public array $price = ['from' => null, 'to' => null];"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:range
            wire:model.live="price"
            label="Price"
            min="0"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Price: <strong class="font-mono text-zinc-900 dark:text-white">{{ json_encode($price) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Amounts"
        php="public array $budget = ['from' => null, 'to' => null];"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:range
            wire:model="budget"
            type="money"
            label="Budget"
            currency="BRL"
            from-label="Min."
            to-label="Max."
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Budget: <strong class="font-mono text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.budget)">{{ json_encode($budget) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>
</x-showcase.page>
