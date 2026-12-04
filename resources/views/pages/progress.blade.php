<?php

use Livewire\Component;

new class extends Component {
    public int $percent = 0;

    public int $usage = 85;

    public function hydrate(): void
    {
        $this->percent = $this->percent >= 100 ? 0 : $this->percent + 10;
    }
};

?>
<x-showcase.page slug="progress">
    <x-showcase.example
        title="Updated by Livewire"
        php="public int $percent = 0;

public function hydrate(): void
{
    // A real import would update it; here each poll adds 10.
    $this->percent = $this->percent >= 100 ? 0 : $this->percent + 10;
}"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:progress
            :value="$percent"
            label="Import"
            wire:poll.1s
        />
    </x-showcase.example>

    <x-showcase.example title="Colors by value" php="public int $usage = 85;" preview-class="grid gap-4 max-w-md">
        <tk:progress
            :value="$usage"
            :thresholds="[80 => 'amber', 100 => 'red']"
        />

        {{-- demo --}}
        <div class="flex items-center gap-2">
            @foreach ([50, 85, 120] as $value)
                <tk:button size="xs" variant="ghost" wire:click="$set('usage', {{ $value }})">{{ $value }}</tk:button>
            @endforeach
            <span class="text-sm text-zinc-500">Usage: <strong class="text-zinc-900 dark:text-white">{{ $usage }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Colors" description="`color` paints the bar; `variant='accent'` uses the theme accent." preview-class="grid gap-4 max-w-md">
        <tk:progress :value="30" color="blue" label="Uploads" />
        <tk:progress :value="55" color="green" label="Storage" />
        <tk:progress :value="80" color="amber" label="Quota" />
        <tk:progress :value="95" color="red" label="Disk" />
        <tk:progress :value="60" variant="accent" label="Accent" />
    </x-showcase.example>

    <x-showcase.example title="Sizes and square" description="`size` sets the bar height and text size; `square` gives square ends." preview-class="grid gap-4 max-w-md">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:progress :$size :value="40" :label="'Size '.$size" />
        @endforeach
        <tk:progress square size="xl" color="green" :value="80" label="Square" />
    </x-showcase.example>

    <x-showcase.example title="Percentage position" description="`position` puts the percentage at `bottom`, `top`, `left`, `right`, or hides it with `none`." preview-class="grid gap-4 max-w-md">
        @foreach (['top', 'bottom', 'left', 'right', 'none'] as $position)
            <tk:progress :$position :value="65" :label="'Position '.$position" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Overlay edges" description="`overlay` lays a square bar over its positioned parent: `top`, `bottom`, or `fill` behind the content." preview-class="grid gap-4 sm:grid-cols-3">
        <div class="relative flex h-24 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 text-sm dark:border-white/10">
            Top
            <tk:progress :value="40" overlay="top" />
        </div>
        <div class="relative flex h-24 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 text-sm dark:border-white/10">
            Bottom
            <tk:progress :value="70" overlay="bottom" color="green" />
        </div>
        <div class="relative flex h-24 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 text-sm dark:border-white/10">
            <tk:progress :value="55" overlay="fill" color="blue" />
            <span class="relative">Fill</span>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the track; `bar:` reaches the filled bar and `percent:` the percentage text." preview-class="grid gap-4 max-w-md">
        <tk:progress
            :value="72"
            size="lg"
            label="Profile completion"
            class="bg-zinc-100"
            bar:class="bg-linear-to-r from-blue-500 to-green-500"
            percent:class="font-semibold"
        />
    </x-showcase.example>
</x-showcase.page>
