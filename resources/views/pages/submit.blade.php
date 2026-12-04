<?php

use Livewire\Component;

new class extends Component {
    public string $name = 'Ana Souza';

    public ?string $savedName = null;

    public function save(): void
    {
        usleep(800000);

        $this->savedName = $this->name;
    }
};

?>
<x-showcase.page slug="submit">
    <x-showcase.example
        title="Usage"
        demo
        preview-class="grid gap-4 max-w-md"
        php="public string $name = 'Ana Souza';

public function save(): void
{
    // ...
}"
    >
        <form wire:submit="save">
            <tk:input wire:model="name" />

            <tk:submit
                label="Save"
                variant="primary"
            />
        </form>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Saved: <strong class="text-zinc-900 dark:text-white">{{ $savedName ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Content in the slot" description="The slot takes the place of `label` and can hold markup.">
        <form onsubmit="return false">
            <tk:submit>Send <strong>now</strong></tk:submit>
        </form>
    </x-showcase.example>

    <x-showcase.example title="Variants, sizes and icons" description="Every `tk:button` prop passes through: `variant`, `color`, `size`, `icon` and `icon-trailing`.">
        <form class="flex flex-wrap items-center gap-3" onsubmit="return false">
            <tk:submit label="Create account" variant="primary" icon-trailing="mdi:arrow-right" />
            <tk:submit label="Approve" variant="filled" color="green" icon="mdi:check" />
            <tk:submit label="Delete" variant="danger" size="sm" icon="mdi:trash-can-outline" />
            <tk:submit label="Send" size="lg" icon="mdi:send" />
        </form>
    </x-showcase.example>

    <x-showcase.example
        title="Loading and disabled"
        description="`loading` picks another spinner, `:loading=false` turns it off, and a button rendered `disabled` shows no spinner."
        php="public function save(): void
{
    // ...
}"
    >
        <form wire:submit="save" class="flex flex-wrap items-center gap-3">
            <tk:submit label="Dots spinner" loading="dots" />
            <tk:submit label="No spinner" :loading="false" />
            <tk:submit label="Disabled" disabled />
        </form>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes and attributes go to the `<button>`, as on `tk:button`; here it fills the form width." preview-class="grid gap-4 max-w-md">
        <form class="grid gap-3" onsubmit="return false">
            <tk:input name="name" label="Name" placeholder="Ana Souza" />
            <tk:submit label="Create account" class="w-full" variant="primary" icon-trailing="mdi:arrow-right" icon-trailing:class="size-4" />
        </form>
    </x-showcase.example>
</x-showcase.page>
