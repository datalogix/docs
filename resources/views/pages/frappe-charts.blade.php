<?php

use Livewire\Component;

new class extends Component {
    public array $chart = [
        'type' => 'line',
        'height' => 250,
        'data' => [
            'labels' => ['Jan', 'Feb', 'Mar'],
            'datasets' => [['name' => 'Sales', 'values' => [30, 40, 45]]],
        ],
    ];

    public function with(): array
    {
        return ['regions' => collect([
            ['id' => 1, 'name' => 'Europe', 'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], 'totals' => [42, 48, 51, 58, 63, 70]],
            ['id' => 2, 'name' => 'Americas', 'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], 'totals' => [35, 33, 40, 44, 41, 49]],
        ])->map(fn (array $region) => (object) $region)];
    }

    public function addMonth(): void
    {
        $this->chart['data']['labels'][] = 'Apr';
        $this->chart['data']['datasets'][0]['values'][] = 50;
    }

    public function resetMonths(): void
    {
        $this->chart['data']['labels'] = ['Jan', 'Feb', 'Mar'];
        $this->chart['data']['datasets'][0]['values'] = [30, 40, 45];
    }
};

?>
<x-showcase.page slug="frappe-charts">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:frappe-charts
            :options="[
                'type' => 'bar',
                'data' => [
                    'labels' => ['Jan', 'Feb', 'Mar'],
                    'datasets' => [['name' => 'Sales', 'values' => [30, 40, 45]]],
                ],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Updated by Livewire"
        php="public array $chart = [
    'type' => 'line',
    'height' => 250,
    'data' => [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [['name' => 'Sales', 'values' => [30, 40, 45]]],
    ],
];

public function addMonth(): void
{
    $this->chart['data']['labels'][] = 'Apr';
    $this->chart['data']['datasets'][0]['values'][] = 50;
}"
        preview-class="grid gap-4"
    >
        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <tk:button size="sm" icon="mdi:plus" wire:click="addMonth">Add month</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetMonths">Reset</tk:button>
            <span class="text-sm text-zinc-500">{{ count($chart['data']['labels']) }} points</span>
        </div>
        {{-- /demo --}}

        <tk:frappe-charts
            label="Sales per month"
            :options="$chart"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        php="public function with(): array
{
    return ['regions' => collect([
        ['id' => 1, 'name' => 'Europe', 'months' => ['Jan', ..., 'Jun'], 'totals' => [42, 48, 51, 58, 63, 70]],
        ['id' => 2, 'name' => 'Americas', 'months' => ['Jan', ..., 'Jun'], 'totals' => [35, 33, 40, 44, 41, 49]],
    ])->map(fn (array $region) => (object) $region)];
}"
        preview-class="grid gap-4"
    >
        <div class="grid grid-cols-2 gap-4">
            @foreach ($regions as $region)
                <tk:frappe-charts
                    :label="'Sales in '.$region->name"
                    :options="[
                        'type' => 'line',
                        'data' => [
                            'labels' => $region->months,
                            'datasets' => [['name' => $region->name, 'values' => $region->totals]],
                        ],
                    ]"
                    wire:key="sales-{{ $region->id }}"
                />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Options from an endpoint"
        preview-class="grid gap-4"
    >
        <tk:fetchable
            url="/apexcharts-frappe-response"
            chart="frappe-charts"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Chart types and colors"
        description="`type` picks the kind of chart: `bar`, `line`, `pie`, `donut`, `percentage` or `heatmap`. `colors` sets one color per dataset or slice."
        preview-class="grid gap-6"
    >
        <tk:frappe-charts
            label="Visitors this week"
            :options="[
                'type' => 'line',
                'height' => 220,
                'colors' => ['#8b5cf6', '#f59e0b'],
                'lineOptions' => ['regionFill' => 1, 'hideDots' => 1],
                'data' => [
                    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    'datasets' => [
                        ['name' => 'This week', 'values' => [820, 932, 901, 934, 1290, 1330, 1320]],
                        ['name' => 'Last week', 'values' => [700, 810, 850, 880, 1010, 1150, 1100]],
                    ],
                ],
            ]"
        />

        <tk:frappe-charts
            label="Orders by status"
            :options="[
                'type' => 'donut',
                'height' => 260,
                'colors' => ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'],
                'data' => [
                    'labels' => ['Delivered', 'Shipped', 'Pending', 'Cancelled'],
                    'datasets' => [['values' => [64, 22, 9, 5]]],
                ],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag each time the chart is drawn, with the Frappe Charts instance in `$event.detail.chart`. Here buttons outside add and remove points through its `addDataPoint()` and `removeDataPoint()`."
        preview-class="grid gap-4"
    >
        <div x-data="{ chart: null, day: 5 }" class="grid gap-3">
            <tk:frappe-charts
                label="Sign-ups per day"
                :options="[
                    'type' => 'bar',
                    'height' => 250,
                    'data' => [
                        'labels' => ['Day 1', 'Day 2', 'Day 3', 'Day 4'],
                        'datasets' => [['name' => 'Sign-ups', 'values' => [18, 26, 21, 30]]],
                    ],
                ]"
                x-on:rendered="chart = $event.detail.chart"
            />

            <div class="flex gap-2">
                <tk:button size="sm" icon="mdi:plus" x-bind:disabled="! chart" x-on:click="Alpine.raw(chart).addDataPoint('Day ' + day++, [Math.round(15 + Math.random() * 20)])">Add day</tk:button>
                <tk:button size="sm" variant="ghost" icon="mdi:minus" x-bind:disabled="! chart" x-on:click="Alpine.raw(chart).removeDataPoint(); day = Math.max(1, day - 1)">Remove last</tk:button>
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the chart `<div>`; `loadable:` reaches the wrapper and `loadable:loading:` the spinner. Frappe Charts has no dark theme, so pick `colors` that read on both."
        preview-class="grid gap-4"
    >
        <tk:frappe-charts
            label="Storage used"
            :options="[
                'type' => 'percentage',
                'height' => 160,
                'colors' => ['#3b82f6', '#8b5cf6', '#f59e0b', '#a1a1aa'],
                'data' => [
                    'labels' => ['Images', 'Videos', 'Documents', 'Free'],
                    'datasets' => [['values' => [38, 24, 12, 26]]],
                ],
            ]"
            class="rounded-lg border border-zinc-200 dark:border-white/10"
            loadable:class="p-2"
            loadable:loading:class="size-10"
        />
    </x-showcase.example>
</x-showcase.page>
