<?php

use Livewire\Component;

new class extends Component {
    public bool $acceptedTerms = false;

    public bool $accepted = false;

    public bool $registered = false;

    public function register(): void
    {
        $this->validate(['acceptedTerms' => 'accepted']);

        $this->registered = true;
    }
};

?>
<x-showcase.page slug="terms">
    <x-showcase.example
        title="As a toggle"
        preview-class="grid gap-4 max-w-md"
        php="public bool $accepted = false;"
    >
        <tk:terms.acceptance
            wire:model="accepted"
            toggle
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Accepted: <strong class="text-zinc-900 dark:text-white" x-text="$wire.accepted ? 'true' : 'false'">{{ $accepted ? 'true' : 'false' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Only some documents"
        description="The sentence is built from the documents given: with only `terms-of-use` or only `privacy-policy`, it names just that one."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:terms.acceptance name="agree_tou" terms-of-use="https://example.com/terms-of-use" />
        <tk:terms.acceptance name="agree_privacy" privacy-policy="https://example.com/privacy" />
    </x-showcase.example>

    <x-showcase.example
        title="Size, color and help"
        description="Every other attribute goes to the checkbox: `size`, `color`, `help`..."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:terms.acceptance name="agree_marketing" size="sm" color="green" help="You can withdraw your consent at any time." privacy-policy="https://example.com/privacy" />
    </x-showcase.example>

    <x-showcase.example
        title="In a sign-up form"
        description="Bound with `wire:model` and validated with the `accepted` rule; the error shows under the checkbox until it is checked."
        preview-class="grid gap-4 max-w-md"
        php="public bool $acceptedTerms = false;

public function register(): void
{
    $this->validate(['acceptedTerms' => 'accepted']);
}"
    >
        <tk:form wire:submit="register" submit:label="Create account" :toast="false">
            <tk:input name="signup_email" label="Email" type="email" />
            <tk:terms.acceptance wire:model="acceptedTerms" terms-of-service="https://example.com/terms-of-service" privacy-policy="https://example.com/privacy" />

            {{-- demo --}}
            @if ($registered)
                <tk:alert type="success" icon="mdi:check">Account created.</tk:alert>
            @endif
            {{-- /demo --}}
        </tk:form>
    </x-showcase.example>
</x-showcase.page>
