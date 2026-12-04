<?php

use Livewire\Component;

new class extends Component {
    public ?string $favoriteFruit = 'b';

    public array $fruits = ['a', 'c'];

    public array $tags = [];

    public array $allTags = ['php' => 'PHP', 'js' => 'JavaScript', 'go' => 'Go'];

    public ?string $country = null;

    public ?string $city = null;

    public ?string $plan = null;

    public ?string $lastPicked = null;

    public function with(): array
    {
        return ['countries' => collect([
            ['code' => 'br', 'name' => 'Brazil'],
            ['code' => 'de', 'name' => 'Germany'],
            ['code' => 'jp', 'name' => 'Japan'],
            ['code' => 'pt', 'name' => 'Portugal'],
            ['code' => 'us', 'name' => 'United States'],
        ])->map(fn (array $country) => (object) $country)];
    }

    public function addTag(string $tag): void
    {
        $this->allTags[$tag] = $tag;
    }
};

?>
<x-showcase.page slug="combobox">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $favoriteFruit = 'b';"
    >
        <tk:combobox
            label="Fruit"
            wire:model="favoriteFruit"
            :options="['a' => 'Apple', 'b' => 'Banana', 'c' => 'Cherry']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$favoriteFruit: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.favoriteFruit)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Creating options"
        preview-class="grid gap-3 max-w-sm"
        php="public array $tags = [];

public array $allTags = ['php' => 'PHP', 'js' => 'JavaScript', 'go' => 'Go'];

public function addTag(string $tag): void
{
    $this->allTags[$tag] = $tag;
}"
    >
        <tk:combobox
            wire:model.live="tags"
            :options="$allTags"
            multiple
            trigger="input"
            creatable
            label="Tags"
            x-on:created="$wire.addTag($event.detail.value)"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$tags: <strong class="text-zinc-900 dark:text-white">{{ json_encode($tags) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $country = null;

public function with(): array
{
    return ['countries' => collect([
        ['code' => 'br', 'name' => 'Brazil'],
        ['code' => 'de', 'name' => 'Germany'],
        // ...
    ])->map(fn (array $country) => (object) $country)];
}"
    >
        <tk:combobox
            label="Country"
            wire:model="country"
        >
            @foreach ($countries as $country)
                <tk:combobox.option
                    :value="$country->code"
                    :label="$country->name"
                    wire:key="country-{{ $country->code }}"
                />
            @endforeach
        </tk:combobox>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$country: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.country)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Picking several"
        preview-class="grid gap-4 max-w-md"
        php="public array $fruits = ['a', 'c'];"
    >
        <tk:combobox
            label="Fruits"
            wire:model="fruits"
            multiple
            :options="['a' => 'Apple', 'b' => 'Banana', 'c' => 'Cherry']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$fruits: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.fruits)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Typing in the field"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $favoriteFruit = 'b';"
    >
        <tk:combobox
            label="Fruit"
            wire:model="favoriteFruit"
            trigger="input"
            :options="['a' => 'Apple', 'b' => 'Banana', 'c' => 'Cherry']"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$favoriteFruit: <strong class="text-zinc-900 dark:text-white" x-text="JSON.stringify($wire.favoriteFruit)"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Search without accents"
        description="The search ignores case and accents: `sao` finds São Paulo."
        preview-class="grid gap-4 max-w-md"
        php="public ?string $city = null;"
    >
        <tk:combobox
            wire:model="city"
            label="City"
            trigger="input"
            placeholder="Start typing a city"
            :options="['sp' => 'São Paulo', 'rj' => 'Rio de Janeiro', 'lis' => 'Lisbon', 'nyc' => 'New York', 'tyo' => 'Tokyo', 'ber' => 'Berlin']"
        />
    </x-showcase.example>

    <x-showcase.example title="Groups and no search" description="Keyed nested arrays render a heading before their options. `searchable` set to `false` removes the search box for short lists." preview-class="grid gap-4 max-w-md">
        <tk:combobox
            name="ingredient"
            label="Ingredient"
            :options="[
                'Fruits' => ['apple' => 'Apple', 'banana' => 'Banana'],
                'Vegetables' => ['carrot' => 'Carrot', 'spinach' => 'Spinach'],
            ]"
        />
        <tk:combobox name="priority" label="Priority" :searchable="false" :options="['low' => 'Low', 'normal' => 'Normal', 'high' => 'High']" />
    </x-showcase.example>

    <x-showcase.example title="States and sizes" description="`disabled` keeps the field out of the tab order and `readonly` stops it from opening; `size` scales it, and `icon` and `help` work as on any field." preview-class="grid gap-4 max-w-md">
        <tk:combobox name="team" label="Team" icon="mdi:account-group" help="Who handles new tickets." size="sm" :options="['sales' => 'Sales', 'support' => 'Support', 'billing' => 'Billing']" />
        <tk:combobox name="region" label="Region" disabled :options="['eu' => 'Europe', 'us' => 'United States']" />
        <tk:combobox name="warehouse" label="Warehouse" readonly placeholder="Assigned automatically" :options="['north' => 'North', 'south' => 'South']" />
    </x-showcase.example>

    <x-showcase.example
        title="Badges and disabled options"
        description="An option written in the slot can carry a `badge`, and `disabled` keeps it in the list but stops it from being picked."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:combobox name="tier" label="Plan">
            <tk:combobox.option value="free" label="Free" />
            <tk:combobox.option value="pro" label="Pro" badge="New" />
            <tk:combobox.option value="legacy" label="Legacy" disabled />
        </tk:combobox>
    </x-showcase.example>

    <x-showcase.example
        title="Picked event"
        description="`picked` fires on the tag with `{ value }` when the user picks or clears an option; here it calls Livewire through `$wire`."
        preview-class="grid gap-4 max-w-md"
        php="public ?string $plan = null;

public ?string $lastPicked = null;"
    >
        <tk:combobox
            wire:model="plan"
            label="Plan"
            :options="['free' => 'Free', 'pro' => 'Pro', 'team' => 'Team']"
            x-on:picked="$wire.lastPicked = $event.detail.value ?? 'cleared'"
        />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last picked: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastPicked ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`combobox:class` styles the field, and prefixed attributes reach the panel (`popover:`), the inner listbox (`listbox:search:`, `listbox:no-records:`) and each option (`option:`)." preview-class="grid gap-4 max-w-md">
        <tk:combobox
            name="language"
            label="Language"
            :options="['en' => 'English', 'pt' => 'Portuguese', 'es' => 'Spanish', 'fr' => 'French']"
            combobox:class="font-medium"
            popover:class="shadow-lg"
            listbox:search:placeholder="Find a language"
            listbox:no-records:label="No language found"
            option:class="text-sm"
        />
    </x-showcase.example>
</x-showcase.page>
