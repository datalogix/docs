<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $destination = '';

    public array $cities = ['Recife', 'Rio de Janeiro', 'Rio Branco', 'Salvador'];

    public string $search = '';

    public array $customerNames = [
        'Acme Corporation', 'Globex Inc.', 'Initech', 'Umbrella Ltd.', 'Stark Industries',
        'Wayne Enterprises', 'Wonka Industries', 'Cyberdyne Systems', 'Soylent Corp.', 'Hooli',
    ];

    public string $billingCountry = 'Brazil';

    public array $tags = ['laravel', 'livewire', 'alpine', 'tailwind', 'php', 'vite'];

    public array $addedTags = [];

    #[Computed]
    public function customers(): array
    {
        return collect($this->customerNames)
            ->filter(fn (string $name) => str_contains(strtolower($name), strtolower($this->search)))
            ->take(20)
            ->values()
            ->all();
    }

    public function addTag(string $tag): void
    {
        $this->addedTags = array_values(array_unique([...$this->addedTags, $tag]));
    }

    public function removeTag(string $tag): void
    {
        $this->addedTags = array_values(array_diff($this->addedTags, [$tag]));
    }
};

?>
<x-showcase.page slug="autocomplete">
    <x-showcase.example title="Show all on focus" description="By default nothing shows while the input is empty. `hide-empty` set to `false` lists every suggestion as soon as the input is focused." preview-class="grid gap-4 max-w-md">
        <tk:autocomplete name="department" label="Department" :hide-empty="false" :options="['Engineering', 'Marketing', 'Sales', 'Support', 'Finance']" />
    </x-showcase.example>

    <x-showcase.example
        title="Field props and states"
        description="The field props (`label`, `help`, `icon`, `size`...) work as on `tk:input`. A `disabled` or `readonly` input never opens the list."
        preview-class="grid gap-4 max-w-md"
        php="public string $billingCountry = 'Brazil';"
    >
        <tk:autocomplete name="country" label="Country" icon="mdi:earth" help="Free text is allowed." :options="['Brazil', 'Portugal', 'United States', 'Germany', 'Japan']" />
        <tk:autocomplete wire:model="billingCountry" label="Billing country" readonly :options="['Brazil', 'Portugal']" />
        <tk:autocomplete name="disabled_country" label="Shipping country" size="sm" disabled :options="['Brazil', 'Portugal']" />
    </x-showcase.example>

    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public string $destination = '';

public array $cities = ['Recife', 'Rio de Janeiro', 'Rio Branco', 'Salvador'];"
    >
        <tk:autocomplete
            label="City"
            wire:model="destination"
            :options="$cities"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$destination: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.destination)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Suggestions filtered on the server"
        preview-class="grid gap-4 max-w-md"
        php="public string $search = '';

public array $customerNames = ['Acme Corporation', 'Globex Inc.', 'Initech', /* ... */];

#[Computed]
public function customers(): array
{
    return collect($this->customerNames)
        ->filter(fn (string $name) => str_contains(strtolower($name), strtolower($this->search)))
        ->take(20)
        ->values()
        ->all();
}"
    >
        <tk:autocomplete
            label="Customer"
            wire:model.live.debounce.300ms="search"
            :options="$this->customers"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Acting on the choice"
        preview-class="grid gap-4 max-w-md"
        php="public array $tags = ['laravel', 'livewire', 'alpine', 'tailwind', 'php', 'vite'];

public array $addedTags = [];

public function addTag(string $tag): void
{
    $this->addedTags = array_values(array_unique([...$this->addedTags, $tag]));
}"
    >
        <tk:autocomplete
            name="tag"
            label="Add a tag"
            clear-on-select
            :options="$tags"
            x-on:selected="$wire.addTag($event.detail.item.title)"
        />

        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm text-zinc-500">Added:</span>
            @forelse ($addedTags as $tag)
                <tk:badge wire:key="tag-{{ $tag }}" color="indigo" closable close:wire:click="removeTag('{{ $tag }}')">{{ $tag }}</tk:badge>
            @empty
                <span class="text-sm text-zinc-500">—</span>
            @endforelse
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Typo tolerance" description="The search ignores case and accents but not typos. `fuse-options` raises the Fuse.js `threshold` so `aple` still finds Apple." preview-class="grid gap-4 max-w-md">
        <tk:autocomplete name="fruit" label="Fruit" :fuse-options="['threshold' => 0.5]" :options="['Apple', 'Apricot', 'Banana', 'Blueberry', 'Strawberry']" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<input>`; prefixed attributes reach the panel (`popover:`), the list (`items:`) and each suggestion (`items:item:`)." preview-class="grid gap-4 max-w-md">
        <tk:autocomplete
            name="state"
            label="State"
            :options="['Paraná', 'Pernambuco', 'Paraíba', 'Piauí', 'Santa Catarina']"
            class="font-medium"
            popover:class="shadow-lg"
            items:item:class="text-sm"
        />
    </x-showcase.example>
</x-showcase.page>
