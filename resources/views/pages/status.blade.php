<?php

use Livewire\Component;

new class extends Component {
    public string $revenue = 'R$ 12.480';

    public int $orders = 342;

    public int $refunds = 3;

    public function newOrder(): void
    {
        $this->orders++;
    }
};

?>
<x-showcase.page slug="status">
    <x-showcase.example
        title="A row from data"
        preview-class="grid gap-4"
        php="public string $revenue = 'R$ 12.480';

public int $orders = 342;

public int $refunds = 3;"
    >
        <tk:status.group
            :items="[
                ['title' => 'Revenue', 'value' => $revenue, 'color' => 'green'],
                ['title' => 'Orders', 'value' => $orders, 'href' => '#a-row-from-data', 'icon' => 'mdi:cart'],
                ['title' => 'Refunds', 'value' => $refunds, 'color' => 'red'],
            ]"
        />

        {{-- demo --}}
        <div>
            <tk:button size="sm" icon="mdi:plus" wire:click="newOrder">New order</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>


    <x-showcase.example title="Colors and icons" description="`color` tints the background and the value; `icon` sits before the texts." preview-class="grid gap-4 sm:grid-cols-3">
        <tk:status color="green" value="R$ 12k" title="Revenue" description="+8% this month" icon="mdi:cash" />
        <tk:status color="blue" value="1,204" title="Visitors" description="+3% this week" icon="mdi:account-group" />
        <tk:status color="red" value="3" title="Refunds" description="-2 since yesterday" icon="mdi:cash-refund" />
        <tk:status color="amber" value="18" title="Pending" icon="mdi:clock-outline" />
        <tk:status color="violet" value="4.8" title="Rating" icon="mdi:star" />
        <tk:status value="27" title="Tickets" icon="mdi:lifebuoy" />
    </x-showcase.example>

    <x-showcase.example title="Trend colors" description="The trend color comes from its sign: a `+` is green, a `-` is red, and `0%` has no color nor arrow." preview-class="grid gap-4 sm:grid-cols-3">
        <tk:status value="R$ 12k" title="Revenue" trend="+8%" />
        <tk:status value="18" title="Refunds" trend="-2%" />
        <tk:status value="1,204" title="Visitors" trend="0%" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the value size and the padding." preview-class="grid gap-4 sm:grid-cols-3">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:status :$size value="42" :title="'Size '.$size" />
        @endforeach
    </x-showcase.example>


    <x-showcase.example title="Prepend, append and actions" description="`prepend`, `append` and `actions` add content before the value, after the texts and as actions." preview-class="grid gap-4 sm:grid-cols-2">
        <tk:status value="99%" title="Availability">
            <x-slot:prepend><tk:badge size="sm" color="green">Live</tk:badge></x-slot:prepend>
            <x-slot:append><span class="text-xs text-zinc-500 dark:text-zinc-400">Last 30 days</span></x-slot:append>
            <x-slot:actions><tk:button size="sm">Details</tk:button></x-slot:actions>
        </tk:status>
    </x-showcase.example>


    <x-showcase.example title="Group size" description="`size` on the group is passed to every tile and also sets the gap." preview-class="grid gap-4">
        <tk:status.group size="sm">
            <tk:status value="128" title="Active users" />
            <tk:status value="12" title="New today" color="green" />
            <tk:status value="2" title="Churned" color="red" />
        </tk:status.group>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the texts block; `container:` reaches the tile and `value:` the large value." preview-class="grid gap-4 max-w-xs">
        <tk:status value="342" title="Orders" container:class="border border-zinc-200 dark:border-white/10" value:class="tabular-nums" />
    </x-showcase.example>
</x-showcase.page>
