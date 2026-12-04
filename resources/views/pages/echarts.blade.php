<?php

use Livewire\Component;

new class extends Component {
    public array $chart = [
        'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
        'yAxis' => ['type' => 'value'],
        'series' => [['type' => 'bar', 'data' => [30, 40, 45]]],
    ];

    public ?string $selectedProduct = null;

    public function with(): array
    {
        return ['regions' => collect([
            ['id' => 1, 'name' => 'Europe', 'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], 'totals' => [42, 48, 51, 58, 63, 70]],
            ['id' => 2, 'name' => 'Americas', 'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'], 'totals' => [35, 33, 40, 44, 41, 49]],
        ])->map(fn (array $region) => (object) $region)];
    }

    public function addMonth(): void
    {
        $this->chart['xAxis']['data'][] = 'Apr';
        $this->chart['series'][0]['data'][] = 50;
    }

    public function resetMonths(): void
    {
        $this->chart['xAxis']['data'] = ['Jan', 'Feb', 'Mar'];
        $this->chart['series'][0]['data'] = [30, 40, 45];
    }

    public function selectProduct(string $product): void
    {
        $this->selectedProduct = $product;
    }
};

?>
<x-showcase.page slug="echarts">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:echarts
            :options="[
                'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
                'yAxis' => ['type' => 'value'],
                'series' => [['type' => 'bar', 'data' => [30, 40, 45]]],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Updated by Livewire"
        php="public array $chart = [
    'xAxis' => ['type' => 'category', 'data' => ['Jan', 'Feb', 'Mar']],
    'yAxis' => ['type' => 'value'],
    'series' => [['type' => 'bar', 'data' => [30, 40, 45]]],
];

public function addMonth(): void
{
    $this->chart['xAxis']['data'][] = 'Apr';
    $this->chart['series'][0]['data'][] = 50;
}"
        preview-class="grid gap-4"
    >
        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <tk:button size="sm" icon="mdi:plus" wire:click="addMonth">Add month</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetMonths">Reset</tk:button>
            <span class="text-sm text-zinc-500">{{ count($chart['xAxis']['data']) }} bars</span>
        </div>
        {{-- /demo --}}

        <tk:echarts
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
                <tk:echarts
                    :label="'Sales in '.$region->name"
                    :options="[
                        'xAxis' => ['type' => 'category', 'data' => $region->months],
                        'yAxis' => ['type' => 'value'],
                        'series' => [['type' => 'line', 'data' => $region->totals]],
                    ]"
                    class="h-64"
                    wire:key="sales-{{ $region->id }}"
                />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Options from an endpoint"
        :live="false"
    >
        <tk:fetchable
            url="/reports/sales"
            chart="echarts"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Chart types"
        description="Each series has its own `type`: `line`, `bar`, `pie`, `scatter`, `gauge`... A height class on the tag replaces the default height."
        preview-class="grid gap-6 sm:grid-cols-2"
    >
        <tk:echarts
            label="Visitors this week"
            class="h-72"
            :options="[
                'tooltip' => ['trigger' => 'axis'],
                'xAxis' => ['type' => 'category', 'data' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']],
                'yAxis' => ['type' => 'value'],
                'series' => [['name' => 'Visitors', 'type' => 'line', 'smooth' => true, 'areaStyle' => (object) [], 'data' => [820, 932, 901, 934, 1290, 1330, 1320]]],
            ]"
        />

        <tk:echarts
            label="Orders by status"
            class="h-72"
            :options="[
                'tooltip' => ['trigger' => 'item'],
                'legend' => ['bottom' => 0],
                'series' => [[
                    'name' => 'Orders',
                    'type' => 'pie',
                    'radius' => ['40%', '65%'],
                    'label' => ['show' => false],
                    'data' => [
                        ['name' => 'Delivered', 'value' => 64],
                        ['name' => 'Shipped', 'value' => 22],
                        ['name' => 'Pending', 'value' => 9],
                        ['name' => 'Cancelled', 'value' => 5],
                    ],
                ]],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag when the chart is drawn, with the ECharts instance in `$event.detail.chart`; its `on()` listens to the library's events. Here a click on a bar calls a Livewire action."
        php="public ?string $selectedProduct = null;

public function selectProduct(string $product): void
{
    $this->selectedProduct = $product;
}"
        preview-class="grid gap-4"
    >
        <tk:echarts
            label="Best sellers"
            class="h-72"
            :options="[
                'tooltip' => ['trigger' => 'axis'],
                'xAxis' => ['type' => 'value'],
                'yAxis' => ['type' => 'category', 'data' => ['Coffee mug', 'Notebook', 'T-shirt', 'Hoodie']],
                'series' => [['name' => 'Units', 'type' => 'bar', 'data' => [180, 240, 310, 120]]],
            ]"
            x-on:rendered="$event.detail.chart.off('click'); $event.detail.chart.on('click', (params) => $wire.selectProduct(params.name))"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Click a bar. Selected: <strong class="text-zinc-900 dark:text-white">{{ $selectedProduct ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the chart `<div>`, its height included; `loadable:` reaches the wrapper and `loadable:loading:` the spinner."
        preview-class="grid gap-4"
    >
        <tk:echarts
            label="Order fulfilment"
            :options="[
                'series' => [[
                    'type' => 'gauge',
                    'progress' => ['show' => true, 'width' => 14],
                    'axisLine' => ['lineStyle' => ['width' => 14]],
                    'detail' => ['valueAnimation' => true, 'formatter' => '{value}%'],
                    'data' => [['value' => 86, 'name' => 'On time']],
                ]],
            ]"
            class="h-72 rounded-lg border border-zinc-200 dark:border-white/10"
            loadable:class="p-2"
            loadable:loading:class="size-10"
        />
    </x-showcase.example>
</x-showcase.page>
