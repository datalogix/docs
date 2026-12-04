<?php

use Livewire\Component;

new class extends Component {
    public ?string $contactPhone = null;

    public ?string $mobile = null;
};

?>
<x-showcase.page slug="phone">
    <x-showcase.example
        title="Usage"
        php="public ?string $contactPhone = null;"
        preview-class="grid gap-3 max-w-sm"
    >
        <tk:phone
            wire:model="contactPhone"
            label="Phone"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Phone: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.contactPhone)">{{ json_encode($contactPhone) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Fewer countries"
        php="public ?string $mobile = null;"
        preview-class="grid gap-3 max-w-sm"
    >
        <tk:phone
            wire:model="mobile"
            country="pt"
            :countries="['pt', 'br', 'ao', 'mz']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Mobile: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.mobile)">{{ json_encode($mobile) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>
</x-showcase.page>
