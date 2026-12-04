<?php

use Livewire\Component;

new class extends Component {
    public string $query = '';

    public array $results = ['Ana Souza', 'Bruno Reis', 'Caio Lima', 'Davi Luz'];

    public function search(): void
    {
        usleep(800_000);

        $this->results = array_values(array_filter(
            ['Ana Souza', 'Bruno Reis', 'Caio Lima', 'Davi Luz'],
            fn (string $name) => str_contains(strtolower($name), strtolower($this->query)),
        ));
    }
};

?>
<x-showcase.page slug="skeleton">
    <x-showcase.example
        title="While Livewire loads"
        php="public string $query = '';

public array $results = [];

public function search(): void
{
    // Find the results for $query...
}"
        preview-class="grid gap-4 max-w-md"
    >
        <form wire:submit="search">
            <tk:input
                wire:model="query"
                placeholder="Search customers"
                icon="mdi:magnify"
            />
        </form>

        <div
            wire:loading.remove
            wire:target="search"
        >
            @foreach ($results as $result)
                <p wire:key="result-{{ $result }}">{{ $result }}</p>
            @endforeach
        </div>

        <tk:skeleton.group
            wire:loading.flex
            wire:target="search"
            animate="pulse"
        >
            @foreach (range(1, 3) as $i)
                <tk:skeleton.line />
            @endforeach
        </tk:skeleton.group>
    </x-showcase.example>

    <x-showcase.example title="Shapes" description="`line`, `circle` and `box` take a `size`; the bare `tk:skeleton` is sized with classes.">
        <tk:skeleton.circle size="sm" />
        <tk:skeleton.circle />
        <tk:skeleton.circle size="lg" />
        <tk:skeleton.box size="sm" />
        <tk:skeleton.box />
        <tk:skeleton.box size="lg" />
        <tk:skeleton class="h-4 w-24" />
    </x-showcase.example>

    <x-showcase.example title="Animations" description="`animate` on the group is `shimmer` (a band sweeping across) or `pulse` (fading in and out), inherited by the shapes inside." preview-class="grid gap-6 sm:grid-cols-2">
        <tk:skeleton.group animate="shimmer">
            <tk:skeleton.line class="w-1/3" />
            <tk:skeleton.line />
            <tk:skeleton.line class="w-2/3" />
        </tk:skeleton.group>

        <tk:skeleton.group animate="pulse">
            <tk:skeleton.line class="w-1/3" />
            <tk:skeleton.line />
            <tk:skeleton.line class="w-2/3" />
        </tk:skeleton.group>
    </x-showcase.example>

    <x-showcase.example title="Group size" description="`size` on the group sets the gap between placeholders." preview-class="grid gap-6 sm:grid-cols-3">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:skeleton.group :$size>
                <tk:skeleton.line />
                <tk:skeleton.line />
                <tk:skeleton.line />
            </tk:skeleton.group>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the placeholder; width, height and rounding classes replace the defaults." preview-class="grid gap-4 max-w-md">
        <tk:skeleton.box class="h-40 w-full rounded-xl" />
    </x-showcase.example>
</x-showcase.page>
