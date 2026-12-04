<?php

use Livewire\Component;

new class extends Component {
    public array $planList = [
        ['id' => 1, 'name' => 'Starter', 'price' => '$9', 'features' => ['1 project', 'Email support']],
        ['id' => 2, 'name' => 'Team', 'price' => '$29', 'features' => ['10 projects', 'Priority support']],
    ];

    public ?string $chosenPlan = null;

    public int $invited = 0;

    public function with(): array
    {
        return ['plans' => collect($this->planList)->map(fn (array $plan) => (object) $plan)];
    }

    public function choose(int $id): void
    {
        $this->chosenPlan = collect($this->planList)->firstWhere('id', $id)['name'];
    }

    public function invite(): void
    {
        $this->invited++;
    }
};

?>
<x-showcase.page slug="card">

    <x-showcase.example
        title="Header actions"
        preview-class="grid gap-4 max-w-md"
        php="public function invite(): void
{
    // ...
}"
    >
        <tk:card
            title="Team members"
            subtitle="Who can access this project"
        >
            <x-slot:actions>
                <tk:button
                    size="sm"
                    icon="mdi:plus"
                    wire:click="invite"
                >
                    Invite
                </tk:button>
            </x-slot:actions>

            <ul>
                <li>Ana</li>
                <li>Bruno</li>
            </ul>
        </tk:card>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Invites sent: <strong class="text-zinc-900 dark:text-white">{{ $invited }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4"
        php="public array $planList = [
    ['id' => 1, 'name' => 'Starter', 'price' => '$9', 'features' => ['1 project', 'Email support']],
    ['id' => 2, 'name' => 'Team', 'price' => '$29', 'features' => ['10 projects', 'Priority support']],
];

public function with(): array
{
    return ['plans' => collect($this->planList)->map(fn (array $plan) => (object) $plan)];
}

public function choose(int $id): void
{
    // ...
}"
    >
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($plans as $plan)
                <tk:card
                    :title="$plan->name"
                    :subtitle="$plan->features"
                    wire:key="plan-{{ $plan->id }}"
                >
                    <x-slot:actions>
                        <tk:badge>{{ $plan->price }}</tk:badge>
                    </x-slot:actions>

                    <tk:button
                        variant="primary"
                        wire:click="choose({{ $plan->id }})"
                    >
                        Choose
                    </tk:button>
                </tk:card>
            @endforeach
        </div>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Chosen: <strong class="text-zinc-900 dark:text-white">{{ $chosenPlan ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>
    <x-showcase.example title="Plain and with description" description="A card with only a body, and one with a `description` paragraph under the subtitle. `icon` and `badge` are passed to the title." preview-class="grid gap-4 sm:grid-cols-2">
        <tk:card>A card with only a body.</tk:card>

        <tk:card title="Projects" icon="mdi:folder" badge="New" subtitle="Active work" description="Projects you own or were invited to.">
            8 projects
        </tk:card>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the font size, padding, spacing and radius." preview-class="grid gap-4 sm:grid-cols-3 items-start">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:card :$size :title="'Size '.$size" subtitle="Card subtitle">Body text.</tk:card>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Separator" description="The line is drawn automatically when the header has more than a title; `separator` forces it on, `:separator='false'` turns it off." preview-class="grid gap-4 sm:grid-cols-2">
        <tk:card title="Only a title" separator>Separator forced on.</tk:card>
        <tk:card title="Title" subtitle="With a subtitle" :separator="false">Separator turned off.</tk:card>
    </x-showcase.example>

    <x-showcase.example title="Header, prepend and append" description="`header` goes edge to edge above the padded area; `prepend` and `append` go above the title and under the description." preview-class="grid gap-4 max-w-sm">
        <tk:card title="Storage" subtitle="Plan usage">
            <x-slot:header>
                <div class="bg-blue-50 px-4 py-2 text-xs font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">Upgrade available</div>
            </x-slot:header>
            <x-slot:prepend><tk:badge size="sm" color="green">Active</tk:badge></x-slot:prepend>
            <x-slot:append><span class="text-xs text-zinc-500">Renews on Jan 1</span></x-slot:append>

            <tk:progress :value="64" label="Storage used" />
        </tk:card>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Prefixed attributes reach the inner elements: `title:level` makes the title a heading, `section:` the padded area, `content:` the body." preview-class="grid gap-4 max-w-sm">
        <tk:card title="Orders" title:level="2" section:class="p-8" content:class="text-zinc-500">
            No orders yet.
        </tk:card>
    </x-showcase.example>
</x-showcase.page>
