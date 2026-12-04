<?php

use Livewire\Component;

new class extends Component {
    public ?string $meetingDate = '2026-10-15';

    public ?string $stay = null;

    public ?string $days = '2026-10-01,2026-10-03';

    public ?string $booking = null;

    public array $bookedDates = [];

    public ?string $checkIn = null;

    public function mount(): void
    {
        $this->bookedDates = [now()->addDays(6)->toDateString(), now()->addDays(7)->toDateString()];
    }

    public function pickCheckIn(?string $value): void
    {
        $this->checkIn = $value;
    }
};

?>
<x-showcase.page slug="calendar">
    <x-showcase.example
        title="Binding to Livewire"
        php="public ?string $meetingDate = '2026-10-15';"
        preview-class="grid gap-3 justify-items-center"
    >
        <tk:calendar wire:model="meetingDate" />

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <span class="text-sm text-zinc-500">$meetingDate: <strong class="text-zinc-900 dark:text-white" x-text="$wire.meetingDate ?? '—'"></strong></span>
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="$set('meetingDate', '2026-10-15')">Reset</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Range"
        php="public ?string $stay = null;"
        preview-class="grid gap-3 justify-items-center"
    >
        <tk:calendar
            wire:model="stay"
            range
            min-range="2"
            max-range="14"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$stay: <strong class="text-zinc-900 dark:text-white" x-text="$wire.stay ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Several dates"
        php="public ?string $days = '2026-10-01,2026-10-03';"
        preview-class="grid gap-3 justify-items-center"
    >
        <tk:calendar
            wire:model="days"
            multiple
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$days: <strong class="text-zinc-900 dark:text-white" x-text="$wire.days || '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Blocking dates from data"
        php="public ?string $booking = null;

public array $bookedDates = [];

public function mount(): void
{
    $this->bookedDates = [now()->addDays(6)->toDateString(), now()->addDays(7)->toDateString()];
}"
        preview-class="grid gap-3 justify-items-center"
    >
        <tk:calendar
            wire:model="booking"
            range
            :min="now()"
            :unavailable="$bookedDates"
            months="2"
            today
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$booking: <strong class="text-zinc-900 dark:text-white" x-text="$wire.booking ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sizes and colors" description="`size` scales the grid and `color` paints the selected days." preview-class="flex flex-wrap items-start justify-center gap-6">
        <tk:calendar :value="now()->toDateString()" size="sm" color="green" />
        <tk:calendar :value="now()->toDateString().'/'.now()->addDays(3)->toDateString()" range color="red" />
    </x-showcase.example>

    <x-showcase.example title="Header and week options" description="`selectable-header` turns the title into month and year selects, `week-numbers` adds ISO week numbers, `fixed-weeks` keeps six rows and `start-day` sets the first day of the week." preview-class="flex flex-wrap items-start justify-center gap-6">
        <tk:calendar selectable-header week-numbers />
        <tk:calendar fixed-weeks start-day="1" />
    </x-showcase.example>

    <x-showcase.example title="Static and limits" description="`static` shows the selection read-only; `:navigation='false'` keeps the user on the month shown; `min` and `max` bound the pickable days." preview-class="flex flex-wrap items-start justify-center gap-6">
        <tk:calendar static :value="now()->toDateString()" />
        <tk:calendar :navigation="false" :min="now()->startOfMonth()->addDays(4)" :max="now()->startOfMonth()->addDays(20)" />
    </x-showcase.example>

    <x-showcase.example
        title="Picked event"
        description="`picked` fires on the tag with the new selection in `$event.detail.value`; here it calls a Livewire action."
        php="public ?string $checkIn = null;

public function pickCheckIn(?string $value): void
{
    $this->checkIn = $value;
}"
        preview-class="grid gap-3 justify-items-center"
    >
        <tk:calendar x-on:picked="$wire.pickCheckIn($event.detail.value)" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Check-in: <strong class="text-zinc-900 dark:text-white">{{ $checkIn ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Alpine binding" description="`x-model` binds the selection to Alpine data, without the server." preview-class="grid gap-3 justify-items-center">
        <div x-data="{ day: null }" class="grid justify-items-center gap-3">
            <tk:calendar x-model="day" />
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Day: <strong class="text-zinc-900 dark:text-white" x-text="day ?? '—'"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Prefixed attributes reach the inner parts: `day:` each day button, `nav-prev:` and `nav-next:` the arrows." :center="true">
        <tk:calendar day:class="rounded-full" nav-prev:tooltip="Back" nav-next:tooltip="Forward" />
    </x-showcase.example>
</x-showcase.page>
