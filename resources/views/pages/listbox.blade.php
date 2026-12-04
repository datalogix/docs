<?php

use Livewire\Component;

new class extends Component {
    public string|int|null $picked = null;

    public ?string $lastSelected = null;

    public function with(): array
    {
        return ['countries' => collect([
            ['id' => 1, 'name' => 'Brazil'],
            ['id' => 2, 'name' => 'Germany'],
            ['id' => 3, 'name' => 'Japan'],
            ['id' => 4, 'name' => 'Portugal'],
            ['id' => 5, 'name' => 'United States'],
        ])->map(fn (array $country) => (object) $country)];
    }

    public function pick(string|int $value): void
    {
        $this->picked = $value;
    }
};

?>
<x-showcase.page slug="listbox">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-sm"
        php="public string|int|null $picked = null;

public function pick(string|int $value): void
{
    $this->picked = $value;
}"
    >
        <tk:listbox label="Fruits">
            <tk:listbox.item
                label="Apple"
                wire:click="pick('apple')"
            />
            <tk:listbox.item
                label="Banana"
                wire:click="pick('banana')"
            />
            <tk:listbox.item
                label="Cherry"
                wire:click="pick('cherry')"
            />
        </tk:listbox>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Picked: <strong class="text-zinc-900 dark:text-white">{{ $picked ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Icons, badges and disabled" description="Options take the element props (`icon`, `badge`, `kbd`, `suffix`); `disabled` keeps an option visible but skipped by the arrows and the pointer." preview-class="grid gap-4 max-w-sm">
        <tk:listbox label="Actions" :searchable="false">
            <tk:listbox.item label="New invoice" icon="mdi:file-plus" kbd="⌘N" />
            <tk:listbox.item label="Inbox" icon="mdi:inbox" badge="12" />
            <tk:listbox.item label="Customers" icon="mdi:account-multiple" suffix="1,204" />
            <tk:listbox.item label="Archive" icon="mdi:archive" disabled />
        </tk:listbox>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the search box and the options, from `xs` to `3xl`, and sets the list's maximum height." preview-class="grid gap-4 sm:grid-cols-3">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:listbox :$size :searchable="false" :label="'Size '.$size">
                <tk:listbox.item label="Apple" icon="mdi:food-apple" />
                <tk:listbox.item label="Banana" icon="mdi:fruit-pineapple" />
            </tk:listbox>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="No records message" description="`no-records` changes the message shown when nothing matches; the `empty` slot replaces it." preview-class="grid gap-4 max-w-sm">
        <tk:listbox label="Members" no-records="No member matches your search">
            <tk:listbox.item label="Ana Souza" />
            <tk:listbox.item label="Bruno Lima" />
        </tk:listbox>
    </x-showcase.example>

    <x-showcase.example
        title="Options from data"
        preview-class="grid gap-4 max-w-sm"
        php="public function with(): array
{
    return ['countries' => collect([
        ['id' => 1, 'name' => 'Brazil'],
        ['id' => 2, 'name' => 'Germany'],
        // ...
    ])->map(fn (array $country) => (object) $country)];
}

public function pick(string|int $value): void
{
    // ...
}"
    >
        <tk:listbox
            label="Countries"
            :items="$countries->map(fn ($country) => ['label' => $country->name, 'icon' => 'mdi:flag', 'wire:click' => 'pick('.$country->id.')'])"
            hide-empty
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Picked: <strong class="text-zinc-900 dark:text-white">{{ $picked ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Selected event"
        description="`selected` fires on the tag after the option's action ran, with the option in `item`. `clear-on-select` empties the search box after a pick."
        preview-class="grid gap-4 max-w-sm"
        php="public ?string $lastSelected = null;"
    >
        <tk:listbox label="Statuses" clear-on-select x-on:selected="$wire.lastSelected = $event.detail.item.el.textContent.trim()">
            <tk:listbox.item label="Paid" icon="mdi:check-circle" />
            <tk:listbox.item label="Pending" icon="mdi:clock-outline" />
            <tk:listbox.item label="Overdue" icon="mdi:alert-circle" />
        </tk:listbox>
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last selected: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastSelected ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the wrapper; prefixed attributes reach the search input (`search:`), the list (`items:`) and each option from `items` (`item:`)." preview-class="grid gap-4 max-w-sm">
        <tk:listbox
            :items="['Apple', 'Banana', 'Cherry', 'Grape', 'Mango', 'Orange', 'Peach']"
            label="Fruits"
            class="rounded-lg border border-zinc-200 p-2 dark:border-white/10"
            search:placeholder="Find a fruit"
            items:class="max-h-40"
            item:class="font-medium"
        />
    </x-showcase.example>
</x-showcase.page>
