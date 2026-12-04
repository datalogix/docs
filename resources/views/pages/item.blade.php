<?php

use Livewire\Component;

new class extends Component {
    public bool $twoFactor = false;
};

?>
<x-showcase.page slug="item">
    <x-showcase.example
        title="A switch in the actions"
        description="Any control fits in `actions`; here a switch bound to Livewire, with the description following it."
        php="public bool $twoFactor = false;"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:item icon="mdi:shield-check-outline" title="Two-factor authentication" :description="$twoFactor ? 'On' : 'Off'">
            <x-slot:actions>
                <tk:switch wire:model.live="twoFactor" aria-label="Two-factor authentication" />
            </x-slot:actions>
        </tk:item>
    </x-showcase.example>

    <x-showcase.example title="With an avatar" description="The `icon` slot takes any content, such as an avatar." preview-class="grid gap-4 max-w-xl">
        <tk:item.group>
            @foreach (['Ana Souza' => 'Admin', 'Bruno Reis' => 'Editor'] as $name => $role)
                <tk:item :title="$name" :description="$role">
                    <x-slot:icon><tk:avatar :$name size="sm" /></x-slot:icon>
                    <x-slot:actions><tk:button size="sm" variant="ghost" icon="mdi:dots-horizontal" tooltip="Options" /></x-slot:actions>
                </tk:item>
            @endforeach
        </tk:item.group>
    </x-showcase.example>
</x-showcase.page>
