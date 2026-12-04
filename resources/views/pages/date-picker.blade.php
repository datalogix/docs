<?php

use Livewire\Component;
use TALLKit\Livewire\DateRange;

new class extends Component {
    public ?string $dueDate = '2026-10-15';

    public ?string $period = null;

    public ?string $typedDate = null;

    public ?string $stay = null;

    public array $bookedDates = [];

    public ?DateRange $lastWeek = null;

    public ?string $holidays = '2026-12-24,2026-12-25,2026-12-31';

    public ?string $deliveryDate = null;

    public ?string $lastPicked = null;

    public function mount(): void
    {
        $this->bookedDates = [now()->addDays(5)->toDateString(), now()->addDays(6)->toDateString()];
        $this->lastWeek = DateRange::last7Days();
    }
};

?>
<x-showcase.page slug="date-picker">
    <x-showcase.example
        title="Binding to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $dueDate = '2026-10-15';"
    >
        <tk:date-picker
            wire:model="dueDate"
            label="Date"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Date: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.dueDate)">{{ json_encode($dueDate) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Range with presets"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $period = null;"
    >
        <tk:date-picker
            wire:model="period"
            range
            presets
            label="Period"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Period: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.period)">{{ json_encode($period) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Typing the date"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $typedDate = null;"
    >
        <tk:date-picker
            wire:model="typedDate"
            trigger="input"
            label="Date"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Date: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.typedDate)">{{ json_encode($typedDate) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Confirming a stay"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $stay = null;

public array $bookedDates = [];

public function mount(): void
{
    $this->bookedDates = [now()->addDays(5)->toDateString(), now()->addDays(6)->toDateString()];
}"
    >
        <tk:date-picker
            wire:model="stay"
            range
            :min="now()"
            :unavailable="$bookedDates"
            months="2"
            confirm
            label="Stay"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Stay: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.stay)">{{ json_encode($stay) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A DateRange property"
        description="A property typed as `DateRange` receives the range as an object, which also keeps the chosen preset (`$period->preset()`)."
        preview-class="grid gap-4 max-w-md"
        php="use TALLKit\Livewire\DateRange;

public ?DateRange $lastWeek = null;

public function mount(): void
{
    $this->lastWeek = DateRange::last7Days();
}"
    >
        <tk:date-picker wire:model.live="lastWeek" range presets label="Period" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">
            Period: <strong class="text-zinc-900 dark:text-white">{{ $lastWeek ?? '—' }}</strong>
            @if ($lastWeek?->preset())
                ({{ $lastWeek->preset()->value }})
            @endif
        </span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Native date input" description="`inputs` adds a native date input under the calendar, to type the date or pick it with the browser's own picker." preview-class="grid gap-4 max-w-md">
        <tk:date-picker name="hire_date" inputs label="Hire date" />
    </x-showcase.example>

    <x-showcase.example title="Minimum range" description="With `range`, `min-range` sets the fewest days a range may span, counting both ends: a shorter second click starts a new range." preview-class="grid gap-4 max-w-md">
        <tk:date-picker name="rental" range min-range="3" label="Rental (3 days or more)" />
    </x-showcase.example>

    <x-showcase.example
        title="Several dates"
        description="With `multiple` the popover stays open while picking and the value is a comma-separated list of dates."
        preview-class="grid gap-4 max-w-md"
        php="public ?string $holidays = '2026-12-24,2026-12-25,2026-12-31';"
    >
        <tk:date-picker wire:model.live="holidays" multiple label="Holidays" open-to="2026-12-01" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Holidays: <strong class="text-zinc-900 dark:text-white" x-text="$wire.holidays || '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Calendar options" description="`today` adds a button to jump to the current month, `selectable-header` turns the title into month and year selects, `week-numbers` adds ISO weeks and `format` sets how the date is shown." preview-class="grid gap-4 max-w-md">
        <tk:date-picker name="report_date" label="Report date" today selectable-header week-numbers fixed-weeks format="long" />
    </x-showcase.example>

    <x-showcase.example title="Sizes and states" description="`size` scales the field; `disabled` blocks it and `readonly` shows the value without opening. `clearable` set to `false` hides the Clear button." preview-class="grid gap-4 max-w-md">
        <tk:date-picker name="small_date" label="Small" size="sm" :clearable="false" />
        <tk:date-picker name="disabled_date" label="Disabled" disabled />
        <tk:date-picker name="read_only_date" value="2026-11-20" label="Read-only" readonly />
    </x-showcase.example>

    <x-showcase.example
        title="Picked event"
        description="`picked` fires on the tag with `{ value }` when the user picks a day; here it is written to a Livewire property through `$wire`."
        preview-class="grid gap-4 max-w-md"
        php="public ?string $deliveryDate = null;

public ?string $lastPicked = null;"
    >
        <tk:date-picker wire:model="deliveryDate" label="Delivery date" x-on:picked="$wire.lastPicked = $event.detail.value ?? 'cleared'" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last picked: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastPicked ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box around the button; prefixed attributes reach the button (`trigger:`), the calendar (`calendar:day:`) and the footer buttons (`apply:label`)." preview-class="grid gap-4 max-w-md">
        <tk:date-picker
            name="event_date"
            label="Event date"
            class="max-w-60"
            trigger:class="font-semibold"
            calendar:day:class="rounded-full"
            color="violet"
            confirm
            apply:label="Done"
        />
    </x-showcase.example>
</x-showcase.page>
