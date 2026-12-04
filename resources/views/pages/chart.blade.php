<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $library = 'echarts';

    public array $options = [
        'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
        'yAxis' => ['type' => 'value'],
        'series' => [['type' => 'bar', 'data' => [30, 40, 45]]],
    ];

    public array $chart = [
        'chart' => ['type' => 'bar', 'height' => 300],
        'series' => [['name' => 'Sales', 'data' => [30, 40, 45]]],
        'xaxis' => ['categories' => ['Jan', 'Feb', 'Mar']],
    ];

    public string $switchedLibrary = 'chartjs';

    public bool $chartReady = false;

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

    public function markReady(): void
    {
        $this->chartReady = true;
    }

    #[Computed]
    public function switchedOptions(): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr'];
        $orders = [120, 190, 150, 210];

        return match ($this->switchedLibrary) {
            'apexcharts' => [
                'chart' => ['type' => 'bar', 'height' => 300, 'toolbar' => ['show' => false]],
                'series' => [['name' => 'Orders', 'data' => $orders]],
                'xaxis' => ['categories' => $labels],
            ],
            'echarts' => [
                'xAxis' => ['type' => 'category', 'data' => $labels],
                'yAxis' => ['type' => 'value'],
                'series' => [['name' => 'Orders', 'type' => 'bar', 'data' => $orders]],
                'tooltip' => ['trigger' => 'axis'],
            ],
            'frappe-charts' => [
                'type' => 'bar',
                'height' => 300,
                'data' => ['labels' => $labels, 'datasets' => [['name' => 'Orders', 'values' => $orders]]],
            ],
            default => [
                'type' => 'bar',
                'data' => ['labels' => $labels, 'datasets' => [['label' => 'Orders', 'data' => $orders]]],
            ],
        };
    }
};

?>
<x-showcase.page slug="chart">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:chart
            library="chartjs"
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
        title="Choosing the library"
        php="public string $library = 'echarts';

public array $options = [
    'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
    'yAxis' => ['type' => 'value'],
    'series' => [['type' => 'bar', 'data' => [30, 40, 45]]],
];"
        preview-class="grid gap-4"
    >
        <tk:chart
            :library="$library"
            :options="$options"
            label="Sales per month"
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

        <tk:chart
            library="apexcharts"
            label="Sales per month"
            :options="$chart"
        />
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
        title="Switching the library"
        description="Each library has its own options, so switching the library also switches the options. A `wire:key` per library draws a new chart when it changes."
        php="public string $switchedLibrary = 'chartjs';

#[Computed]
public function switchedOptions(): array
{
    return match ($this->switchedLibrary) {
        'apexcharts' => ['chart' => ['type' => 'bar', 'height' => 300], 'series' => [...], 'xaxis' => [...]],
        'echarts' => ['xAxis' => [...], 'yAxis' => ['type' => 'value'], 'series' => [...]],
        'frappe-charts' => ['type' => 'bar', 'height' => 300, 'data' => [...]],
        default => ['type' => 'bar', 'data' => [...]],
    };
}"
        preview-class="grid gap-4"
    >
        <div class="flex flex-wrap gap-2">
            @foreach (['apexcharts' => 'ApexCharts', 'chartjs' => 'Chart.js', 'echarts' => 'ECharts', 'frappe-charts' => 'Frappe Charts'] as $value => $name)
                <tk:button
                    size="sm"
                    :variant="$switchedLibrary === $value ? 'primary' : 'outline'"
                    wire:click="$set('switchedLibrary', '{{ $value }}')"
                >{{ $name }}</tk:button>
            @endforeach
        </div>

        <tk:chart :library="$switchedLibrary" :options="$this->switchedOptions" label="Orders per month" wire:key="orders-{{ $switchedLibrary }}" />
    </x-showcase.example>

    <x-showcase.example
        title="Label and description"
        description="`label` names the chart for screen readers and `description` gives its main takeaway, linked with `aria-describedby`."
        preview-class="grid gap-4"
    >
        <tk:chart
            library="echarts"
            label="Sales by region"
            description="Europe brings almost half of the sales."
            class="h-72"
            :options="[
                'tooltip' => ['trigger' => 'item'],
                'series' => [[
                    'type' => 'pie',
                    'radius' => ['40%', '70%'],
                    'data' => [
                        ['name' => 'Europe', 'value' => 48],
                        ['name' => 'Americas', 'value' => 32],
                        ['name' => 'Asia', 'value' => 20],
                    ],
                ]],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag each time the chart is drawn, with the instance in `$event.detail.chart`. `loadable:x-on:completed` fires when the library is loaded."
        php="public bool $chartReady = false;

public function markReady(): void
{
    $this->chartReady = true;
}"
        preview-class="grid gap-4"
    >
        <div x-data="{ libraryReady: false }" class="mx-auto grid w-full max-w-xs gap-3">
            <tk:chart
                library="chartjs"
                label="Refunds"
                :options="[
                    'type' => 'doughnut',
                    'data' => ['labels' => ['Approved', 'Pending', 'Rejected'], 'datasets' => [['data' => [18, 7, 3]]]],
                ]"
                x-on:rendered="$wire.markReady()"
                loadable:x-on:completed="libraryReady = true"
            />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Library loaded: <strong class="text-zinc-900 dark:text-white" x-text="libraryReady ? 'yes' : 'no'"></strong>,
                chart rendered: <strong class="text-zinc-900 dark:text-white" x-text="$wire.chartReady ? 'yes' : 'no'"></strong>
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the chart element; `loadable:` reaches the wrapper and `loadable:loading:` the spinner. The ECharts element takes its height from a class."
        preview-class="grid gap-4"
    >
        <tk:chart
            library="echarts"
            label="Daily visitors"
            :options="[
                'xAxis' => ['type' => 'category', 'data' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']],
                'yAxis' => ['type' => 'value'],
                'series' => [['type' => 'line', 'smooth' => true, 'areaStyle' => (object) [], 'data' => [820, 932, 901, 934, 1290, 1330, 1320]]],
            ]"
            class="h-64 rounded-lg border border-zinc-200 dark:border-white/10"
            loadable:class="p-2"
            loadable:loading:class="size-10"
        />
    </x-showcase.example>
</x-showcase.page>
