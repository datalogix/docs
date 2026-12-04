<?php

use Livewire\Component;

new class extends Component {
    public array $chart = [
        'type' => 'bar',
        'data' => [
            'labels' => ['Jan', 'Feb', 'Mar'],
            'datasets' => [['label' => 'Sales', 'data' => [30, 40, 45]]],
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
        $this->chart['data']['datasets'][0]['data'][] = 50;
    }

    public function resetMonths(): void
    {
        $this->chart['data']['labels'] = ['Jan', 'Feb', 'Mar'];
        $this->chart['data']['datasets'][0]['data'] = [30, 40, 45];
    }
};

?>
<x-showcase.page slug="chartjs">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:chartjs
            :options="[
                'type' => 'bar',
                'data' => [
                    'labels' => ['Jan', 'Feb', 'Mar'],
                    'datasets' => [['label' => 'Sales', 'data' => [30, 40, 45]]],
                ],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Updated by Livewire"
        php="public array $chart = [
    'type' => 'bar',
    'data' => [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [['label' => 'Sales', 'data' => [30, 40, 45]]],
    ],
];

public function addMonth(): void
{
    $this->chart['data']['labels'][] = 'Apr';
    $this->chart['data']['datasets'][0]['data'][] = 50;
}"
        preview-class="grid gap-4"
    >
        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <tk:button size="sm" icon="mdi:plus" wire:click="addMonth">Add month</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetMonths">Reset</tk:button>
            <span class="text-sm text-zinc-500">{{ count($chart['data']['labels']) }} bars</span>
        </div>
        {{-- /demo --}}

        <tk:chartjs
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
                <tk:chartjs
                    :label="'Sales in '.$region->name"
                    :options="[
                        'type' => 'line',
                        'data' => [
                            'labels' => $region->months,
                            'datasets' => [['label' => $region->name, 'data' => $region->totals]],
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
        <div class="mx-auto w-full max-w-xs">
            <tk:fetchable
                url="/chartjs-response"
                chart="chartjs"
            />
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Chart types"
        description="`type` picks the kind of chart: `bar`, `line`, `pie`, `doughnut`, `radar`, `polarArea`... Each dataset is one line or set of bars on the same axes."
        preview-class="grid gap-6 sm:grid-cols-2"
    >
        <tk:chartjs
            label="Visitors this week"
            :options="[
                'type' => 'line',
                'data' => [
                    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    'datasets' => [
                        ['label' => 'This week', 'data' => [820, 932, 901, 934, 1290, 1330, 1320], 'tension' => 0.3],
                        ['label' => 'Last week', 'data' => [700, 810, 850, 880, 1010, 1150, 1100], 'tension' => 0.3],
                    ],
                ],
            ]"
        />

        <tk:chartjs
            label="Orders by status"
            :options="[
                'type' => 'doughnut',
                'data' => [
                    'labels' => ['Delivered', 'Shipped', 'Pending', 'Cancelled'],
                    'datasets' => [['data' => [64, 22, 9, 5]]],
                ],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag each time the chart is drawn, with the Chart.js instance in `$event.detail.chart`. Here buttons outside hide and show a dataset through it."
        preview-class="grid gap-4"
    >
        <div x-data="{ chart: null }" class="grid gap-3">
            <tk:chartjs
                label="Orders and returns"
                :options="[
                    'type' => 'bar',
                    'data' => [
                        'labels' => ['Jan', 'Feb', 'Mar', 'Apr'],
                        'datasets' => [
                            ['label' => 'Orders', 'data' => [120, 190, 150, 210]],
                            ['label' => 'Returns', 'data' => [12, 25, 9, 14]],
                        ],
                    ],
                ]"
                x-on:rendered="chart = $event.detail.chart"
            />

            <div class="flex gap-2">
                <tk:button size="sm" icon="mdi:eye-off" x-bind:disabled="! chart" x-on:click="Alpine.raw(chart).hide(1)">Hide returns</tk:button>
                <tk:button size="sm" icon="mdi:eye" x-bind:disabled="! chart" x-on:click="Alpine.raw(chart).show(1)">Show returns</tk:button>
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<canvas>`; `loadable:` reaches the wrapper and `loadable:loading:` the spinner."
        preview-class="grid gap-4"
    >
        <tk:chartjs
            label="Customer satisfaction"
            :options="[
                'type' => 'radar',
                'data' => [
                    'labels' => ['Delivery', 'Price', 'Quality', 'Support', 'Returns'],
                    'datasets' => [['label' => 'Score', 'data' => [8, 6, 9, 7, 8]]],
                ],
            ]"
            class="rounded-lg border border-zinc-200 p-2 dark:border-white/10"
            loadable:class="mx-auto w-full max-w-sm"
            loadable:loading:class="size-10"
        />
    </x-showcase.example>
</x-showcase.page>
