<?php

use Livewire\Component;

new class extends Component {
    public string $accountPassword = '';

    public bool $shown = false;
};

?>
<x-showcase.page slug="password">
    <x-showcase.example title="Forgot password link" description="The `labelAppend` slot puts content after the label, such as a link to reset the password." preview-class="grid gap-4 max-w-md">
        <tk:password name="current_password" label="Current password">
            <x-slot:labelAppend>
                <tk:link href="#example-forgot-password-link" label="Forgot your password?" class="ms-auto text-sm" />
            </x-slot:labelAppend>
        </tk:password>
    </x-showcase.example>

    <x-showcase.example title="Without the eye button" description="`viewable` set to `false` removes the show-password button." preview-class="grid gap-4 max-w-md">
        <tk:password name="pin" label="PIN" :viewable="false" />
    </x-showcase.example>

    <x-showcase.example title="Icon and size" description="The field control props of `tk:input` work here too: `icon`, `size`, `help`." preview-class="grid gap-4 max-w-md">
        <tk:password name="vault_password" label="Vault password" icon="mdi:lock" size="lg" help="Used to unlock your saved cards." />
    </x-showcase.example>

    <x-showcase.example
        title="Viewed event"
        description="Clicking the eye button fires `viewed` with `{ viewed }` in the detail, whether the password is now shown."
        preview-class="grid gap-4 max-w-md"
        php="public bool $shown = false;"
    >
        <tk:password wire:model="accountPassword" x-on:viewed="$wire.shown = $event.detail.viewed" />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Shown: <strong class="text-zinc-900 dark:text-white" x-text="$wire.shown ? 'yes' : 'no'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`viewable:` attributes go to the show-password button and `input:class` to the `<input>`." preview-class="grid gap-4 max-w-md">
        <tk:password name="secret_key" label="Secret key" viewable:tooltip="Reveal key" viewable:class="text-indigo-500" input:class="font-mono" />
    </x-showcase.example>
</x-showcase.page>
