<?php

use Livewire\Component;

new class extends Component {
    public int $step = 2;

    public function next(): void
    {
        $this->step = min($this->step + 1, 4);
    }

    public function back(): void
    {
        $this->step = max($this->step - 1, 1);
    }
};

?>
<x-showcase.page slug="stepper">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-6 max-w-xl"
        php="public int $step = 2;"
    >
        <tk:stepper
            :current="$step"
            :items="[
                ['label' => 'Cart'],
                ['label' => 'Shipping'],
                ['label' => 'Payment'],
            ]"
        />

        {{-- demo --}}
        <div class="flex items-center gap-2">
            <tk:button size="sm" variant="outline" icon="mdi:arrow-left" wire:click="back" :disabled="$step <= 1" label="Back" />
            <tk:button size="sm" icon-trailing="mdi:arrow-right" wire:click="next" :disabled="$step > 3" label="Next" />
            <span class="ms-2 text-sm text-zinc-500">$step: <strong class="text-zinc-900 dark:text-white">{{ $step }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Icon for the current step" description="`icon-active` sets the icon of the current step, as `icon-completed` does for the completed ones." preview-class="grid gap-4 max-w-xl">
        <tk:stepper
            current="2"
            icon-completed="mdi:check"
            icon-active="mdi:pencil"
            :items="[['label' => 'Details'], ['label' => 'Address'], ['label' => 'Confirm']]"
        />
    </x-showcase.example>

    <x-showcase.example title="Colors" description="`color` paints the completed and current steps and the lines between them: any palette color, or `accent`." preview-class="grid gap-6 max-w-xl">
        @foreach (['green', 'blue', 'violet', 'accent'] as $color)
            <tk:stepper :$color current="3" icon-completed="mdi:check" :items="[['label' => 'Cart'], ['label' => 'Shipping'], ['label' => 'Payment'], ['label' => 'Review']]" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the circles, icons and labels, from `xs` to `3xl`." preview-class="grid gap-6 max-w-xl">
        @foreach (['xs', 'sm', 'md', 'lg'] as $size)
            <tk:stepper :$size current="2" :items="[['label' => 'Cart'], ['label' => 'Shipping'], ['label' => 'Payment']]" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Status by hand" description="`status` sets a step to `completed`, `active` or `pending` without `current`, for progress that is not linear." preview-class="grid gap-4 max-w-xl">
        <tk:stepper>
            <tk:stepper.step label="Identity" status="completed" />
            <tk:stepper.step label="Address" status="pending" />
            <tk:stepper.step label="Documents" status="active" />
        </tk:stepper>
    </x-showcase.example>

    <x-showcase.example title="Steps as links" description="A step takes the link props of Element, such as `href`, so the completed steps can lead back." preview-class="grid gap-4 max-w-xl">
        <tk:stepper current="3">
            <tk:stepper.step label="Cart" href="#cart" />
            <tk:stepper.step label="Shipping" href="#shipping" />
            <tk:stepper.step label="Payment" />
        </tk:stepper>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the row; `step:` reaches each step from `items` and `line:` their lines." preview-class="grid gap-4 max-w-xl">
        <tk:stepper
            current="2"
            :items="[['label' => 'Cart'], ['label' => 'Shipping'], ['label' => 'Payment']]"
            class="rounded-lg bg-zinc-50 p-4 dark:bg-white/5"
            step:class="text-sm"
            line:class="bg-amber-300"
        />
    </x-showcase.example>
<
</x-showcase.page>
