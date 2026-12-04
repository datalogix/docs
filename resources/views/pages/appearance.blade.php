<?php

use Livewire\Component;

new class extends Component {
    public int $saves = 0;

    public function save(): void
    {
        $this->saves++;
    }
};

?>
<x-showcase.page slug="appearance">
    <x-showcase.example title="Toggle options" description="The toggle takes the element props, such as `label` and `kbd`, and the `tk:button` attributes. `animate` set to `false` switches instantly; an array sets the reveal options.">
        <tk:appearance.toggle label="Theme" />
        <tk:appearance.toggle variant="ghost" :animate="false" />
        <tk:appearance.toggle :animate="['duration' => 600]" label="Slow reveal" />
    </x-showcase.example>

    <x-showcase.example title="Account menu with the theme inside">
        <tk:appearance.menu
            name="Ada Lovelace"
            :items="[
                ['label' => 'Profile', 'href' => '#profile'],
                ['label' => 'Settings', 'href' => '#settings'],
            ]"
        />
    </x-showcase.example>

    <x-showcase.example title="Menu controls" description="`control` set to `toggle` puts the toggle button beside the menu instead of the row inside it, and `false` leaves the theme out. With no `items`, the tag renders the toggle alone.">
        <tk:appearance.menu control="toggle" name="Grace Hopper" :items="[['label' => 'Profile', 'href' => '#profile']]" />
        <tk:appearance.menu :control="false" name="Alan Turing" :items="[['label' => 'Profile', 'href' => '#profile']]" />
        <tk:appearance.menu />
    </x-showcase.example>

    <x-showcase.example title="Theme row in your own menu" description="`tk:appearance.menu-item` is the theme row on its own, for a menu built by hand. `label` and `icon` change its text and icon." :center="true">
        <tk:dropdown>
            <tk:dropdown.button label="Options" />

            <tk:menu>
                <tk:menu.item icon="mdi:account" label="Profile" />
                <tk:appearance.menu-item />
                <tk:appearance.menu-item label="Color scheme" icon="mdi:theme-light-dark" />
            </tk:menu>
        </tk:dropdown>
    </x-showcase.example>

    {{-- The tag only prints a script for the <head>: nothing to show in a preview, so code only. --}}
    <x-showcase.example title="Without `tk:html`" :live="false">
        <head>
            <tk:appearance nonce="abc123" />
        </head>
    </x-showcase.example>

    <x-showcase.example
        title="Survives Livewire updates"
        description="The mode lives in the browser, so a Livewire request leaves it alone. Switch the theme, then save: the selector keeps its state."
        php="public int $saves = 0;

public function save(): void
{
    $this->saves++;
}"
    >
        <tk:appearance.selector />
        <tk:button size="sm" variant="primary" icon="mdi:content-save" wire:click="save">Save</tk:button>
        {{-- demo --}}
        <span class="text-sm text-zinc-500">Saved <strong class="text-zinc-900 dark:text-white">{{ $saves }}</strong> times</span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Attributes go to the button group; `system:`, `light:` and `dark:` reach each button, here to change the tooltips.">
        <tk:appearance.selector size="sm" system:tooltip="Same as my device" light:tooltip="Always light" dark:tooltip="Always dark" />
    </x-showcase.example>
</x-showcase.page>
