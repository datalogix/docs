<?php

use Livewire\Component;

new class extends Component {
    public int $outages = 0;

    public array $order = [
        'number' => 1042,
        'customer' => 'Ada Lovelace',
        'total' => 129.9,
        'status' => 'paid',
    ];

    public function reportOutage(): void
    {
        $this->outages++;
    }
};

?>
<x-showcase.page slug="fetchable">
    <x-showcase.example title="Usage" preview-class="grid gap-4">
        <tk:fetchable url="/fetchable-response" />
    </x-showcase.example>

    <x-showcase.example title="Your own markup" preview-class="grid gap-4">
        <tk:fetchable url="/fetchable-response">
            <div>
                <p>Message: <strong x-text="data.message"></strong></p>
            </div>
        </tk:fetchable>
    </x-showcase.example>

    <x-showcase.example title="A chart from an endpoint" preview-class="grid gap-4 max-w-sm">
        <tk:fetchable
            url="/chartjs-response"
            chart="chartjs"
            chart:label="Sales per month"
        />
    </x-showcase.example>

    <x-showcase.example title="Loading on demand" preview-class="grid gap-4">
        <tk:fetchable
            id="report"
            url="/fetchable-response"
            :auto="false"
        />

        <tk:button
            x-data
            x-on:click="Alpine.$data(document.getElementById('report')).fetch()"
            label="Load report"
        />
    </x-showcase.example>

    <x-showcase.example title="Reloading" preview-class="grid gap-4">
        <tk:fetchable url="/fetchable-response">
            <div>
                <pre x-text="JSON.stringify(data)"></pre>

                <tk:button
                    x-on:click="update()"
                    label="Refresh"
                />
                <tk:button
                    x-on:click="fetch('/fetchable-response?verbose=1')"
                    label="Verbose"
                />
            </div>
        </tk:fetchable>
    </x-showcase.example>

    <x-showcase.example title="Data without a request" description="Without a `url`, `data` is shown as it is, here a Livewire property." preview-class="grid gap-4" php="public array $order = [
    'number' => 1042,
    'customer' => 'Ada Lovelace',
    'total' => 129.9,
    'status' => 'paid',
];">
        <tk:fetchable :data="$order" />
    </x-showcase.example>

    <x-showcase.example title="Error state" description="A response with an error status, or a network failure, shows a red message with the reason in place of the content." preview-class="grid gap-4">
        <tk:fetchable url="http://localhost:1/reports" />
    </x-showcase.example>

    <x-showcase.example title="Silent" description="`silent` loads without the spinner and without the `started` event; the previous content stays until the new one is ready." preview-class="grid gap-4">
        <tk:fetchable url="/fetchable-response" silent>
            <div class="flex items-center gap-3">
                <span class="text-sm" x-text="data.message"></span>
                <tk:button size="sm" variant="outline" icon="mdi:refresh" x-on:click="reload()" label="Reload" />
            </div>
        </tk:fetchable>
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`started`, `completed` and `failed` fire on the tag. Here `completed` stores the time in Alpine and `failed` calls a Livewire action."
        preview-class="grid gap-4"
        php="public int $outages = 0;

public function reportOutage(): void
{
    $this->outages++;
}"
    >
        <div x-data="{ lastCheck: null }" class="grid gap-2">
            <tk:fetchable url="/fetchable-response" x-on:completed="lastCheck = new Date().toLocaleTimeString()" />
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Last check: <strong class="text-zinc-900 dark:text-white" x-text="lastCheck ?? '—'"></strong></span>
            {{-- /demo --}}
        </div>

        <div class="grid gap-2">
            <tk:fetchable url="http://localhost:1/status" x-on:failed="$wire.reportOutage()" />
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Outages reported: <strong class="text-zinc-900 dark:text-white">{{ $outages }}</strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the wrapper; prefixed attributes (`loading:`, `json:`, `error:`, `empty:`, `chart:`) reach the parts inside." preview-class="grid gap-4">
        <tk:fetchable url="/fetchable-response" class="rounded-lg border border-zinc-200 p-4 dark:border-white/10" json:class="text-xs" loading:variant="dots" />
    </x-showcase.example>
<
</x-showcase.page>
