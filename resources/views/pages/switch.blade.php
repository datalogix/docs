<?php

use Livewire\Component;

new class extends Component {
    public bool $notify = false;

    public bool $dark = false;

    public array $member = ['id' => 1, 'name' => 'Ana Souza', 'is_admin' => false];

    public array $channels = ['email'];

    public function with(): array
    {
        return ['user' => (object) $this->member];
    }

    public function updatedNotify(): void
    {
        usleep(500_000);
    }

    public function toggleAdmin(int $id): void
    {
        usleep(500_000);

        $this->member['is_admin'] = ! $this->member['is_admin'];
    }
};

?>
<x-showcase.page slug="switch">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public bool $notify = false;

public function updatedNotify(): void
{
    usleep(500_000); // a slow request, to see the spinner
}"
    >
        <tk:switch
            wire:model.live="notify"
            label="Email notifications"
            description="A summary every Monday."
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Notify: <strong class="text-zinc-900 dark:text-white">{{ $notify ? 'true' : 'false' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="State labels"
        preview-class="grid gap-4 max-w-md"
        php="public bool $dark = false;"
    >
        <tk:switch
            wire:model="dark"
            label-on="On"
            label-off="Off"
            :label="false"
            aria-label="Dark mode"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Dark: <strong class="text-zinc-900 dark:text-white" x-text="$wire.dark ? 'true' : 'false'">{{ $dark ? 'true' : 'false' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="An action on change"
        preview-class="grid gap-4 max-w-md"
        php="public array $member = ['id' => 1, 'name' => 'Ana Souza', 'is_admin' => false];

public function with(): array
{
    return ['user' => (object) $this->member];
}

public function toggleAdmin(int $id): void
{
    usleep(500_000); // a slow request, to see the spinner

    $this->member['is_admin'] = ! $this->member['is_admin'];
}"
    >
        <tk:switch
            :checked="$user->is_admin"
            wire:change="toggleAdmin({{ $user->id }})"
            label="Admin"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">{{ $user->name }} is admin: <strong class="text-zinc-900 dark:text-white">{{ $user->is_admin ? 'yes' : 'no' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A group bound to an array"
        description="With `group`, `tk:switch.all` reaches only the switches of that group, anywhere on the page. Switches bound to one array add their `value` to it."
        preview-class="grid gap-3 max-w-sm"
        php="public array $channels = ['email'];"
    >
        <tk:switch.all group="channels" label="All channels" />
        <tk:switch wire:model.live="channels" group="channels" value="email" label="Email" />
        <tk:switch wire:model.live="channels" group="channels" value="sms" label="SMS" />
        <tk:switch wire:model.live="channels" group="channels" value="push" label="Push" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Channels: <strong class="text-zinc-900 dark:text-white">{{ implode(', ', $channels) ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Colors and sizes" description="`color` fills the track while on and `size` scales the switch and its label." preview-class="grid gap-3">
        <div class="flex flex-wrap items-center gap-6">
            @foreach (['accent', 'blue', 'green', 'amber', 'red'] as $color)
                <tk:switch :$color :label="ucfirst($color)" checked />
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-6">
            @foreach (['sm', 'md', 'lg', 'xl'] as $size)
                <tk:switch :$size :label="strtoupper($size)" checked />
            @endforeach
        </div>
    </x-showcase.example>

    <x-showcase.example title="Icons in the knob" description="`icon-on` and `icon-off` put an icon in the knob that follows its state." preview-class="grid gap-4 max-w-md">
        <tk:switch name="sound" label="Sound" icon-on="mdi:volume-high" icon-off="mdi:volume-off" checked />
        <tk:switch name="public_profile" label="Public profile" icon-on="mdi:check" icon-off="mdi:close" color="green" />
    </x-showcase.example>

    <x-showcase.example title="Alignment and disabled" description="`align` places the switch before the label, right after it, or at the ends of the row; `disabled` blocks it." preview-class="grid gap-3 max-w-sm">
        @foreach (['left', 'right', 'justify-left', 'justify-right'] as $align)
            <tk:switch :$align :label="'Align '.$align" />
        @endforeach
        <tk:switch label="Disabled" disabled checked />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<input>`; prefixed attributes reach the track (`control:`), the knob (`icon:`) and the state texts (`label-checked:`, `label-unchecked:`)." preview-class="grid gap-4 max-w-sm">
        <tk:switch
            name="beta"
            label="Beta features"
            color="green"
            align="justify-right"
            label-on="Enabled"
            label-off="Disabled"
            label-checked:class="text-green-600"
            label-unchecked:class="text-zinc-400"
        />
    </x-showcase.example>
</x-showcase.page>
