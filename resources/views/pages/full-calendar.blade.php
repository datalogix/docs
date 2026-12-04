<?php

use Livewire\Component;

new class extends Component {
    public array $events = [
        ['id' => 1, 'title' => 'Kick-off', 'start' => '2026-10-12'],
    ];

    public array $schedule = [];

    public ?string $opened = null;

    public ?string $created = null;

    public function mount(): void
    {
        $this->schedule = [
            ['title' => 'Kick-off', 'start' => now()->startOfWeek()->toDateString()],
            ['title' => 'Design review', 'start' => now()->startOfWeek()->addDays(2)->setTime(14, 0)->toDateTimeLocalString(), 'end' => now()->startOfWeek()->addDays(2)->setTime(15, 30)->toDateTimeLocalString()],
            ['title' => 'Release', 'start' => now()->addDays(10)->toDateString(), 'color' => '#16a34a'],
        ];
    }

    public function addReview(): void
    {
        $this->events[] = ['id' => count($this->events) + 1, 'title' => 'Review', 'start' => '2026-10-20T14:00:00'];
    }

    public function open(string $id): void
    {
        $this->opened = collect($this->events)->firstWhere('id', (int) $id)['title'] ?? null;
    }

    public function create(string $date): void
    {
        $this->created = $date;
    }
};

?>
<x-showcase.page slug="full-calendar">
    <x-showcase.example
        title="Events from Livewire"
        php="public array $events = [
    ['id' => 1, 'title' => 'Kick-off', 'start' => '2026-10-12'],
];

public function addReview(): void
{
    $this->events[] = ['id' => 2, 'title' => 'Review', 'start' => '2026-10-20T14:00:00'];
}"
        preview-class="grid gap-4"
    >
        <tk:full-calendar :options="['initialView' => 'timeGridWeek', 'initialDate' => '2026-10-20', 'events' => $events]" />

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <tk:button size="sm" icon="mdi:plus" wire:click="addReview">Add review</tk:button>
            <span class="text-sm text-zinc-500">Events: <strong class="text-zinc-900 dark:text-white">{{ count($events) }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    {{-- The doc's feed URL is not a route of this site: shown as code only. --}}
    <x-showcase.example title="Events from a URL" :live="false">
        <tk:full-calendar :options="['events' => '/calendar/feed']" />
    </x-showcase.example>

    <x-showcase.example
        title="Callbacks written in JavaScript"
        php="public array $events = [
    ['id' => 1, 'title' => 'Kick-off', 'start' => '2026-10-12'],
];

public function open(string $id): void
{
    // ...
}

public function create(string $date): void
{
    // ...
}"
        preview-class="grid gap-4"
    >
        <tk:full-calendar
            :options="['initialDate' => '2026-10-12', 'events' => $events]"
            data-options="{ eventClick: (info) => $wire.open(info.event.id), dateClick: (info) => $wire.create(info.dateStr) }"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">
            open(): <strong class="text-zinc-900 dark:text-white">{{ $opened ?? '—' }}</strong>
            · create(): <strong class="text-zinc-900 dark:text-white">{{ $created ?? '—' }}</strong>
        </span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Week view and toolbar"
        description="Any FullCalendar option works: here `initialView` opens the week grid and `headerToolbar` adds view switches."
        php="public array $schedule = [];

public function mount(): void
{
    $this->schedule = [
        ['title' => 'Kick-off', 'start' => now()->startOfWeek()->toDateString()],
        ['title' => 'Design review', 'start' => now()->startOfWeek()->addDays(2)->setTime(14, 0)->toDateTimeLocalString(), 'end' => now()->startOfWeek()->addDays(2)->setTime(15, 30)->toDateTimeLocalString()],
        ['title' => 'Release', 'start' => now()->addDays(10)->toDateString(), 'color' => '#16a34a'],
    ];
}"
        preview-class="grid gap-4"
    >
        <tk:full-calendar
            :options="[
                'initialView' => 'timeGridWeek',
                'height' => 500,
                'headerToolbar' => ['left' => 'prev,next today', 'center' => 'title', 'right' => 'dayGridMonth,timeGridWeek,timeGridDay'],
                'events' => $schedule,
            ]"
        />
    </x-showcase.example>

    <x-showcase.example title="Rendered event" description="`rendered` fires with the FullCalendar instance each time the calendar is drawn." preview-class="grid gap-4">
        <div x-data="{ title: '—' }" class="grid gap-3">
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Showing: <strong class="text-zinc-900 dark:text-white" x-text="title"></strong></span>
            {{-- /demo --}}
            <tk:full-calendar
                :options="['initialView' => 'listWeek', 'height' => 'auto', 'events' => $schedule]"
                x-on:rendered="title = $event.detail.fullCalendar.view.title"
            />
        </div>
    </x-showcase.example>

    <x-showcase.example title="Locale and palette" description="`locale` sets the language and `palette` the theme colors." preview-class="grid gap-4">
        <tk:full-calendar locale="en" palette="green" :options="['height' => 'auto', 'events' => $schedule]" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the calendar `<div>`; `loadable:` reaches the wrapper around it." preview-class="grid gap-4">
        <tk:full-calendar
            :options="['initialView' => 'dayGridWeek', 'height' => 'auto', 'events' => $schedule]"
            loadable:class="rounded-lg border border-zinc-200 p-4 dark:border-white/10"
        />
    </x-showcase.example>
</x-showcase.page>
