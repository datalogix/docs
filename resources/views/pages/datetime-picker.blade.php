<?php

use Livewire\Component;

new class extends Component {
    public ?string $startsAt = null;

    public ?string $dueAt = null;

    public ?string $stay = null;
};

?>
<x-showcase.page slug="datetime-picker">
    <x-showcase.example
        title="Usage"
        php="public ?string $startsAt = null;"
        preview-class="grid gap-3 max-w-md"
    >
        <tk:datetime-picker
            wire:model="startsAt"
            label="Starts at"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Starts at: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.startsAt)">{{ json_encode($startsAt) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A default time"
        php="public ?string $dueAt = null;"
        preview-class="grid gap-3 max-w-md"
    >
        <tk:datetime-picker
            wire:model="dueAt"
            label="Due"
            default-time="18:00"
            time:interval="15"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Due: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.dueAt)">{{ json_encode($dueAt) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A range"
        php="public ?string $stay = null;"
        preview-class="grid gap-3 max-w-md"
    >
        <tk:datetime-picker
            wire:model="stay"
            range
            label="Stay"
            default-time="12:00"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Stay: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.stay)">{{ json_encode($stay) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Options for each picker"
        description="`date:` reaches the date picker and `time:` the time picker: here a Today button and week numbers in the calendar, and times in 24-hour format."
        preview-class="grid gap-3 max-w-md"
    >
        <tk:datetime-picker name="published_at" label="Published at" date:today date:week-numbers time:format="24-hour" />
    </x-showcase.example>
</x-showcase.page>
