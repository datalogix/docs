<?php

use Livewire\Component;

new class extends Component {
    public string $query = 'laravel';

    public string $email = 'ana@example.com';

    public string $customer = 'Acme Corporation';

    public int $resets = 0;

    public function resetFilters(): void
    {
        $this->resets++;
    }
};

?>
<x-showcase.page slug="clearable">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public string $query = 'laravel';"
    >
        <tk:input
            wire:model.live="query"
            clearable
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Search: <strong class="text-zinc-900 dark:text-white">{{ json_encode($query) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Cleared event"
        description="`cleared` is dispatched on the input and bubbles: listen on the `tk:input` tag, here to call a Livewire action."
        preview-class="grid gap-4 max-w-md"
        php="public string $customer = 'Acme Corporation';

public int $resets = 0;

public function resetFilters(): void
{
    $this->resets++;
}"
    >
        <tk:input wire:model="customer" label="Customer" clearable x-on:cleared="$wire.resetFilters()" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Cleared <strong class="text-zinc-900 dark:text-white">{{ $resets }}</strong> times</span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="From `tk:input`, the `clearable:` prefix reaches the button: classes, `icon` and `tooltip` pass through to its `tk:button`."
        preview-class="grid gap-4 max-w-md"
        php="public string $email = 'ana@example.com';"
    >
        <tk:input wire:model="email" label="Email" clearable clearable:class="text-red-500" clearable:icon="mdi:trash-can-outline" clearable:tooltip="Remove" />
    </x-showcase.example>
</x-showcase.page>
