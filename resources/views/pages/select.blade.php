<?php

use Livewire\Component;

new class extends Component {
    public string $country = 'br';

    public array $tags = ['php', 'laravel'];

    public array $allTags = [
        'php' => 'PHP',
        'laravel' => 'Laravel',
        'livewire' => 'Livewire',
        'alpine' => 'Alpine.js',
        'tailwind' => 'Tailwind CSS',
    ];

    public string $status = 'draft';

    public array $statuses = [
        'draft' => 'Draft',
        'review' => 'In review',
        'published' => 'Published',
        'archived' => 'Archived',
    ];

    public function updatedStatus(): void
    {
        usleep(600_000);
    }
};

?>
<x-showcase.page slug="select">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public string $country = 'br';"
    >
        <tk:select
            wire:model="country"
            label="Country"
            :options="['us' => 'United States', 'br' => 'Brazil']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$country: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.country)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Label, description and help" description="The field props build what goes around the control: `label`, `description`, `help`, `badge` and `info`." preview-class="grid gap-4 max-w-md">
        <tk:select
            name="timezone"
            label="Timezone"
            badge="Required"
            info="Used for reports and notifications."
            description="All dates are shown in this timezone."
            help="You can change it later in your profile."
            :options="['UTC' => 'UTC', 'America/Sao_Paulo' => 'São Paulo', 'Europe/Lisbon' => 'Lisbon', 'Asia/Tokyo' => 'Tokyo']"
        />
    </x-showcase.example>

    <x-showcase.example title="Without placeholder" description="`:placeholder=&quot;false&quot;` removes the empty first option, so the first real option is selected." preview-class="grid gap-4 max-w-md">
        <tk:select name="currency" label="Currency" :placeholder="false" :options="['usd' => 'USD', 'eur' => 'EUR', 'brl' => 'BRL']" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the control, from `xs` to `3xl`." preview-class="grid gap-4 max-w-md">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:select :$size name="size_{{ $size }}" :label="strtoupper($size)" :options="['s' => 'Small', 'm' => 'Medium', 'l' => 'Large']" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Icon and prefix" description="The field control props put content inside the control (`icon`), and `prefix`/`suffix` attach blocks around it." preview-class="grid gap-4 max-w-md">
        <tk:select name="priority" label="Priority" icon="mdi:flag" :options="['low' => 'Low', 'normal' => 'Normal', 'high' => 'High']" />
        <tk:select name="protocol" label="Website" prefix="Protocol" :placeholder="false" :options="['https' => 'https://', 'http' => 'http://']" />
    </x-showcase.example>

    <x-showcase.example title="Options by hand" description="Without `options`, the slot takes `tk:select.option` tags (or plain `<option>` and `<optgroup>` elements). `selected` picks the initial one." preview-class="grid gap-4 max-w-md">
        <tk:select name="shipping" label="Shipping">
            <tk:select.option value="standard" label="Standard (5-7 days)" />
            <tk:select.option value="express" selected>Express (1-2 days)</tk:select.option>
            <tk:select.option value="pickup" label="Store pickup" />
        </tk:select>
    </x-showcase.example>

    <x-showcase.example
        title="Several values"
        preview-class="grid gap-4 max-w-md"
        php="public array $tags = ['php', 'laravel'];

public array $allTags = [
    'php' => 'PHP',
    'laravel' => 'Laravel',
    'livewire' => 'Livewire',
    'alpine' => 'Alpine.js',
    'tailwind' => 'Tailwind CSS',
];"
    >
        <tk:select
            wire:model="tags"
            multiple
            rows="4"
            :options="$allTags"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$tags: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.tags)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Loading state"
        description="`loading` shows a spinner while the Livewire request runs; with `wire:model.live` the target is the model."
        preview-class="grid gap-4 max-w-md"
        php="public string $status = 'draft';

public array $statuses = [
    'draft' => 'Draft',
    'review' => 'In review',
    'published' => 'Published',
    'archived' => 'Archived',
];

public function updatedStatus(): void
{
    usleep(600_000);
}"
    >
        <tk:select wire:model.live="status" label="Status" :options="$statuses" :placeholder="false" loading />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box when there is an icon; prefixed attributes (`select:`, `option:`, `placeholder:`) reach the inner elements." preview-class="grid gap-4 max-w-md">
        <tk:select name="color" label="Color" icon="mdi:palette" icon:class="text-violet-500" option:class="capitalize" placeholder:disabled :options="['red', 'green', 'blue']" />
    </x-showcase.example>
</x-showcase.page>
