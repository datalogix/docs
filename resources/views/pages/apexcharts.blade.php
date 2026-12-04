<?php

use Livewire\Component;

new class extends Component {
    public array $chart = [
        'chart' => ['type' => 'bar', 'height' => 300],
        'series' => [['name' => 'Sales', 'data' => [30, 40, 45]]],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar']],
    ];

    public array $regions = [
        ['id' => 1, 'name' => 'Europe', 'totals' => [42, 48, 51, 58, 63, 70]],
        ['id' => 2, 'name' => 'Americas', 'totals' => [35, 33, 40, 44, 41, 49]],
    ];

    public ?string $selectedMonth = null;

    public function addMonth(): void
    {
        $this->chart['series'][0]['data'][] = 50;
        $this->chart['xaxis']['categories'][] = 'Apr';
    }

    public function resetMonths(): void
    {
        $this->chart['series'][0]['data'] = [30, 40, 45];
        $this->chart['xaxis']['categories'] = ['Jan', 'Feb', 'Mar'];
    }

    public function selectMonth(string $month): void
    {
        $this->selectedMonth = $month;
    }
};

?>
<x-showcase.page slug="apexcharts">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:apexcharts
            :options="[
                'chart' => ['type' => 'bar', 'height' => 300],
                'series' => [['name' => 'Sales', 'data' => [30, 40, 45]]],
                'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar']],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Updated by Livewire"
        php="public array $chart = [
    'chart' => ['type' => 'bar', 'height' => 300],
    'series' => [['name' => 'Sales', 'data' => [30, 40, 45]]],
    'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar']],
];

public function addMonth(): void
{
    $this->chart['series'][0]['data'][] = 50;
    $this->chart['xaxis']['categories'][] = 'Apr';
}"
        preview-class="grid gap-4"
    >
        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <tk:button size="sm" icon="mdi:plus" wire:click="addMonth">Add month</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetMonths">Reset</tk:button>
            <span class="text-sm text-zinc-500">{{ count($chart['xaxis']['categories']) }} bars</span>
        </div>
        {{-- /demo --}}

        <tk:apexcharts
            label="Sales per month"
            :options="$chart"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Options from an endpoint"
        preview-class="grid gap-4"
    >
        <tk:fetchable
            url="/apexcharts-response"
            chart="apexcharts"
        />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            @foreach ([1, 5, 9] as $start)
                <tk:button size="sm" x-on:click="Alpine.$data($el.closest('section').querySelector('[x-data^=fetchable]')).update('/apexcharts-response?n={{ $start }}')">
                    update('/apexcharts-response?n={{ $start }}')
                </tk:button>
            @endforeach
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Chart types"
        description="`chart.type` picks the kind of chart: `line`, `area`, `bar`, `donut`, `radialBar`... Pie-like charts take a flat `series` and `labels`."
        preview-class="grid gap-6 sm:grid-cols-2"
    >
        <tk:apexcharts
            label="Visitors this week"
            :options="[
                'chart' => ['type' => 'area', 'height' => 250, 'toolbar' => ['show' => false]],
                'series' => [['name' => 'Visitors', 'data' => [820, 932, 901, 934, 1290, 1330, 1320]]],
                'xaxis' => ['categories' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']],
                'stroke' => ['curve' => 'smooth'],
                'dataLabels' => ['enabled' => false],
            ]"
        />

        <tk:apexcharts
            label="Orders by status"
            :options="[
                'chart' => ['type' => 'donut', 'height' => 250],
                'series' => [64, 22, 9, 5],
                'labels' => ['Delivered', 'Shipped', 'Pending', 'Cancelled'],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        description="One chart per record, side by side, each with its own `label` and a `wire:key`."
        php="public array $regions = [
    ['id' => 1, 'name' => 'Europe', 'totals' => [42, 48, 51, 58, 63, 70]],
    ['id' => 2, 'name' => 'Americas', 'totals' => [35, 33, 40, 44, 41, 49]],
];"
        preview-class="grid gap-6 sm:grid-cols-2"
    >
        @foreach ($regions as $region)
            <div class="grid gap-1" wire:key="region-{{ $region['id'] }}">
                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $region['name'] }}</span>

                <tk:apexcharts
                    :label="'Sales in '.$region['name']"
                    :options="[
                        'chart' => ['type' => 'line', 'height' => 140, 'toolbar' => ['show' => false], 'sparkline' => ['enabled' => true]],
                        'series' => [['name' => $region['name'], 'data' => $region['totals']]],
                        'stroke' => ['curve' => 'smooth', 'width' => 3],
                    ]"
                />
            </div>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="ApexCharts' own events, such as `dataPointSelection`, go in `chart.events` through `data-options`: here a click on a bar calls a Livewire action. `rendered` fires on the tag each time the chart is drawn."
        php="public ?string $selectedMonth = null;

public function selectMonth(string $month): void
{
    $this->selectedMonth = $month;
}"
        preview-class="grid gap-4"
    >
        <tk:apexcharts
            label="Orders per month"
            :options="[
                'chart' => ['type' => 'bar', 'height' => 260, 'toolbar' => ['show' => false]],
                'series' => [['name' => 'Orders', 'data' => [120, 190, 150, 210]]],
                'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar', 'Apr']],
            ]"
            data-options="{ chart: { events: { dataPointSelection: (event, chart, { dataPointIndex }) => $wire.selectMonth(['Jan', 'Feb', 'Mar', 'Apr'][dataPointIndex]) } } }"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Click a bar. Selected: <strong class="text-zinc-900 dark:text-white">{{ $selectedMonth ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the chart element; `loadable:` reaches the wrapper and `loadable:loading:` the spinner."
        preview-class="grid gap-4"
    >
        <tk:apexcharts
            label="Conversion rate"
            :options="[
                'chart' => ['type' => 'radialBar', 'height' => 280],
                'series' => [68],
                'labels' => ['Conversion'],
            ]"
            class="rounded-lg border border-zinc-200 dark:border-white/10"
            loadable:class="p-2"
            loadable:loading:class="size-10"
        />
    </x-showcase.example>
</x-showcase.page>
