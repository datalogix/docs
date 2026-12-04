<?php

use Livewire\Component;

new class extends Component {
    public ?string $startsAt = '09:00';

    public ?string $endsAt = null;

    public string $reminders = '08:00,20:00';

    public ?string $pickup = null;

    public ?string $lastPicked = null;
};

?>
<x-showcase.page slug="time-picker">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $startsAt = '09:00';"
    >
        <tk:time-picker
            wire:model="startsAt"
            label="Starts at"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Starts at: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.startsAt)">{{ json_encode($startsAt) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Typing the time"
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $endsAt = null;"
    >
        <tk:time-picker
            wire:model="endsAt"
            trigger="input"
        />
        <tk:time-picker
            wire:model="endsAt"
            :dropdown="false"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Ends at: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.endsAt)">{{ json_encode($endsAt) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Several times"
        preview-class="grid gap-4 max-w-xs"
        php="public string $reminders = '08:00,20:00';"
    >
        <tk:time-picker
            wire:model="reminders"
            multiple
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Reminders: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.reminders)">{{ json_encode($reminders) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sizes and states" description="`size` scales the field and the field props work as usual (`help`, `icon`...); `disabled` blocks it." preview-class="grid gap-4 max-w-xs">
        <tk:time-picker name="small_time" label="Small" size="sm" help="Every 30 minutes." />
        <tk:time-picker name="large_time" label="Large" size="lg" icon="mdi:alarm" />
        <tk:time-picker name="disabled_time" label="Disabled" disabled />
    </x-showcase.example>

    <x-showcase.example
        title="Picked event"
        description="`picked` fires on the tag with `{ value }` when the user picks or types a time."
        preview-class="grid gap-4 max-w-xs"
        php="public ?string $pickup = null;

public ?string $lastPicked = null;"
    >
        <tk:time-picker wire:model="pickup" label="Pickup" x-on:picked="$wire.lastPicked = $event.detail.value ?? 'cleared'" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last picked: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastPicked ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the field; prefixed attributes reach the button (`trigger:`), the list (`list:`) and each time (`slot:`)." preview-class="grid gap-4 max-w-xs">
        <tk:time-picker name="meeting_time" label="Meeting" class="max-w-40" trigger:class="font-semibold" list:class="max-h-60" slot:class="tabular-nums" />
    </x-showcase.example>
</x-showcase.page>
