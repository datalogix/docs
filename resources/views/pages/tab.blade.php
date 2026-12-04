<?php

use Livewire\Component;

new class extends Component {
    public string $section = 'billing';

    public array $loaded = [];

    public array $reports = [
        'sales' => ['label' => 'Sales', 'icon' => 'mdi:chart-line', 'total' => '$48,210'],
        'orders' => ['label' => 'Orders', 'icon' => 'mdi:cart', 'total' => '1,240'],
        'customers' => ['label' => 'Customers', 'icon' => 'mdi:account-group', 'total' => '312'],
    ];

    public function loadTab(string $name): void
    {
        $this->loaded[] = $name;
    }
};

?>
<x-showcase.page slug="tab">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4"
        php="public string $section = 'billing';"
    >
        <tk:tab.group wire:model="section">
            <tk:tab.tabs>
                <tk:tab name="profile" label="Profile" />
                <tk:tab name="billing" label="Billing" badge="2" />
                <tk:tab name="team" label="Team" />
            </tk:tab.tabs>

            <tk:tab.panels>
                <tk:tab.panel name="profile">Profile settings</tk:tab.panel>
                <tk:tab.panel name="billing">Billing settings</tk:tab.panel>
                <tk:tab.panel name="team">Team settings</tk:tab.panel>
            </tk:tab.panels>
        </tk:tab.group>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$section: <strong class="text-zinc-900 dark:text-white" x-text="$wire.section"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` goes from `xs` to `3xl` and is inherited by the tabs." preview-class="grid gap-6">
        @foreach (['xs', 'sm', 'lg'] as $size)
            <tk:tab.group :$size variant="segmented">
                <tk:tab.tabs>
                    <tk:tab name="day" label="Day" />
                    <tk:tab name="week" label="Week" />
                    <tk:tab name="month" label="Month" />
                </tk:tab.tabs>
            </tk:tab.group>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Icons, disabled and selected" description="Tabs take the element props (`icon`, `suffix`...); `disabled` skips a tab and `selected` picks the initial one." preview-class="grid gap-4">
        <tk:tab.group variant="line">
            <tk:tab.tabs>
                <tk:tab name="inbox" icon="mdi:inbox" label="Inbox" badge="12" />
                <tk:tab name="starred" icon="mdi:star" label="Starred" selected />
                <tk:tab name="spam" icon="mdi:alert-octagon" label="Spam" disabled />
            </tk:tab.tabs>

            <tk:tab.panels>
                <tk:tab.panel name="inbox">12 unread messages.</tk:tab.panel>
                <tk:tab.panel name="starred" selected>3 starred messages.</tk:tab.panel>
                <tk:tab.panel name="spam">Nothing here.</tk:tab.panel>
            </tk:tab.panels>
        </tk:tab.group>
    </x-showcase.example>

    <x-showcase.example title="Bound to Alpine" description="`x-model` binds the selected tab to Alpine state, so other controls can switch it." preview-class="grid gap-4">
        <div x-data="{ plan: 'monthly' }" class="grid gap-4">
            <tk:tab.group x-model="plan" variant="segmented">
                <tk:tab.tabs>
                    <tk:tab name="monthly" label="Monthly" />
                    <tk:tab name="yearly" label="Yearly" />
                </tk:tab.tabs>

                <tk:tab.panels>
                    <tk:tab.panel name="monthly">$19 per month.</tk:tab.panel>
                    <tk:tab.panel name="yearly">$190 per year, two months free.</tk:tab.panel>
                </tk:tab.panels>
            </tk:tab.group>

            <div>
                <tk:button size="sm" variant="outline" x-on:click="plan = 'yearly'" label="Switch to yearly" />
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Events and data"
        description="Tabs built with `@foreach`; `changed` fires on the group with the `name` of the new tab, here calling a Livewire action."
        preview-class="grid gap-4"
        php="public array $loaded = [];

public array $reports = [
    'sales' => ['label' => 'Sales', 'icon' => 'mdi:chart-line', 'total' => '$48,210'],
    'orders' => ['label' => 'Orders', 'icon' => 'mdi:cart', 'total' => '1,240'],
    'customers' => ['label' => 'Customers', 'icon' => 'mdi:account-group', 'total' => '312'],
];

public function loadTab(string $name): void
{
    $this->loaded[] = $name;
}"
    >
        <tk:tab.group variant="line" x-on:changed="$wire.loadTab($event.detail.name)">
            <tk:tab.tabs>
                @foreach ($reports as $name => $report)
                    <tk:tab wire:key="tab-{{ $name }}" :$name :icon="$report['icon']" :label="$report['label']" />
                @endforeach
            </tk:tab.tabs>

            <tk:tab.panels>
                @foreach ($reports as $name => $report)
                    <tk:tab.panel wire:key="panel-{{ $name }}" :$name>
                        <p class="text-2xl font-semibold">{{ $report['total'] }}</p>
                        <p class="text-sm text-zinc-500">{{ $report['label'] }} this month</p>
                    </tk:tab.panel>
                @endforeach
            </tk:tab.panels>
        </tk:tab.group>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Loaded: <strong class="text-zinc-900 dark:text-white">{{ $loaded ? implode(', ', $loaded) : '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to each tag; `scrollable:` reaches the scrollable wrapper around the tab list." preview-class="grid gap-4 max-w-sm">
        <tk:tab.group variant="pills">
            <tk:tab.tabs class="gap-4" scrollable:class="-mx-2 px-2">
                @foreach (['January', 'February', 'March', 'April', 'May', 'June'] as $month)
                    <tk:tab :name="strtolower($month)" :label="$month" />
                @endforeach
            </tk:tab.tabs>
        </tk:tab.group>
    </x-showcase.example>
<
</x-showcase.page>
