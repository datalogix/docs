<?php

use Livewire\Component;

new class extends Component {
    public bool $compact = false;
};

?>
<x-showcase.page slug="spacer">
    {{-- In a block preview, so the header takes the full width and the spacer has room to grow. --}}
    <x-showcase.example title="Usage" preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
        <tk:header>
            <tk:brand />
            <tk:spacer />
            <tk:appearance.menu />
        </tk:header>
    </x-showcase.example>

    <x-showcase.example title="Fixed sizes" description="With `size` it is a fixed square gap instead, from `xs` to `3xl`, in a row with no `gap` of its own." preview-class="grid gap-3">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <div class="flex items-center">
                <tk:badge color="blue">{{ $size }}</tk:badge>
                <tk:spacer :$size />
                <tk:badge color="blue">next</tk:badge>
            </div>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="In a column" description="In a flex column the spacer grows vertically, keeping the footer of a card at the bottom." preview-class="flex flex-wrap gap-4">
        @foreach (['Starter' => 'For small teams.', 'Business' => 'For growing teams with more members and projects.'] as $plan => $description)
            <div class="flex h-48 w-56 flex-col gap-2 rounded-lg border border-zinc-200 p-4 dark:border-white/10" wire:key="plan-{{ $loop->index }}">
                <tk:heading level="3" size="sm" :label="$plan" />
                <tk:text size="sm" variant="subtle" :label="$description" />
                <tk:spacer />
                <tk:button size="sm" label="Choose" />
            </div>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Size from state"
        description="The size is a plain prop, so it can follow Livewire state: switch to compact to shrink the gap."
        php="public bool $compact = false;"
        preview-class="grid gap-4"
    >
        <tk:switch wire:model.live="compact" label="Compact" />

        <div class="flex items-center">
            <tk:button variant="primary" label="Save" />
            <tk:spacer :size="$compact ? 'xs' : 'xl'" />
            <tk:button variant="ghost" label="Cancel" />
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes and attributes go to the `<div>`. Here the spacer is hidden on small screens, so the items sit together there.">
        <div class="flex w-full items-center gap-2 rounded-lg border border-zinc-200 p-3 dark:border-white/10">
            <tk:text label="Order #1042" />
            <tk:spacer class="max-sm:hidden" />
            <tk:badge color="green">Paid</tk:badge>
        </div>
    </x-showcase.example>
</x-showcase.page>
