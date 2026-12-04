<?php

use Livewire\Component;

new class extends Component {
    public string $plan = 'pro';

    public string $payment = 'card';

    public array $paymentMethods = [
        ['id' => 'card', 'name' => 'Credit card', 'description' => 'Visa, Mastercard and American Express.'],
        ['id' => 'pix', 'name' => 'Pix', 'description' => 'Instant transfer, confirmed in seconds.'],
        ['id' => 'invoice', 'name' => 'Invoice', 'description' => 'Pay within 30 days. Business accounts only.'],
    ];
};

?>
<x-showcase.page slug="radio">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public string $plan = 'pro';"
    >
        <tk:radio.group
            wire:model="plan"
            label="Plan"
            :options="['free' => 'Free', 'pro' => 'Pro', 'team' => 'Team']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Plan: <strong class="text-zinc-900 dark:text-white" x-text="$wire.plan">{{ $plan }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Colors and sizes" description="`color` fills the selected radio and `size` scales the radios, the legend and the headings. On a group, props for the radios go through `radio:`." preview-class="grid gap-6 sm:grid-cols-3">
        <tk:radio.group name="size_sm" label="Small" size="sm" value="a" radio:color="blue" :options="['a' => 'Option A', 'b' => 'Option B']" />
        <tk:radio.group name="size_md" label="Medium" value="a" radio:color="green" :options="['a' => 'Option A', 'b' => 'Option B']" />
        <tk:radio.group name="size_lg" label="Large" size="lg" value="a" radio:color="violet" :options="['a' => 'Option A', 'b' => 'Option B']" />
    </x-showcase.example>

    <x-showcase.example title="Alignment and disabled" description="`align` places the radio before the label, right after it or at the ends of the row; `disabled` blocks a single option." preview-class="grid gap-3 max-w-sm">
        @foreach (['left', 'right', 'justify-left', 'justify-right'] as $align)
            <tk:radio name="alignment" :value="$align" :$align :label="'Align '.$align" :checked="$align === 'left'" />
        @endforeach
        <tk:radio name="alignment" value="none" label="Unavailable" disabled />
    </x-showcase.example>

    <x-showcase.example
        title="Radios in the group slot"
        description="Radios written in a `@foreach` inside the group slot, each with its own `description`, all bound to one property. The group's `description` goes under the legend."
        preview-class="grid gap-4 max-w-md"
        php="public string $payment = 'card';

public array $paymentMethods = [
    ['id' => 'card', 'name' => 'Credit card', 'description' => 'Visa, Mastercard and American Express.'],
    ['id' => 'pix', 'name' => 'Pix', 'description' => 'Instant transfer, confirmed in seconds.'],
    ['id' => 'invoice', 'name' => 'Invoice', 'description' => 'Pay within 30 days. Business accounts only.'],
];"
    >
        <tk:radio.group label="Payment method" description="You can change it before each order.">
            @foreach ($paymentMethods as $method)
                <div wire:key="payment-{{ $method['id'] }}">
                    <tk:radio wire:model.live="payment" :value="$method['id']" :label="$method['name']" :description="$method['description']" />
                </div>
            @endforeach
        </tk:radio.group>
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Payment: <strong class="text-zinc-900 dark:text-white">{{ $payment }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<input>`; prefixed attributes reach the box (`control:`) and the dot (`icon:`). On a group, `radio:` reaches every radio." preview-class="grid gap-4 max-w-sm">
        <tk:radio.group
            name="theme"
            label="Theme"
            value="system"
            :options="['light' => 'Light', 'dark' => 'Dark', 'system' => 'System']"
            radio:color="blue"
            radio:align="justify-right"
            radio:icon:class="bg-white"
        />
    </x-showcase.example>
</x-showcase.page>
