<?php

use Livewire\Component;

new class extends Component {
    public string $email = '';

    public string $password = '';

    public array $address = ['city' => ''];

    public array $items = [
        ['sku' => 'SKU-001', 'quantity' => 2],
        ['sku' => 'SKU-002', 'quantity' => 0],
    ];

    public function subscribe(): void
    {
        $this->validate(['email' => 'required|email']);
    }

    public function save(): void
    {
        $this->validate(['email' => 'required|email', 'password' => 'required|min:8']);
    }

    public function checkAddress(): void
    {
        $this->validate(['address.city' => 'required']);
    }

    public function checkItems(): void
    {
        $this->validate(['items.*.quantity' => 'integer|min:1']);
    }

    public function clear(): void
    {
        $this->resetErrorBag();
    }
};

?>
<x-showcase.page slug="error">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-3 max-w-md"
        php="public string $email = '';

public function subscribe(): void
{
    $this->validate(['email' => 'required|email']);
}"
    >
        <tk:error name="email" />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            <tk:button size="sm" wire:click="subscribe">Validate email</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:close" wire:click="clear">Clear</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Fields with nested names"
        preview-class="grid gap-3 max-w-md"
        php="public array $address = ['city' => ''];

public array $items = [
    ['sku' => 'SKU-001', 'quantity' => 2],
    ['sku' => 'SKU-002', 'quantity' => 0],
];

public function checkAddress(): void
{
    $this->validate(['address.city' => 'required']);
}

public function checkItems(): void
{
    $this->validate(['items.*.quantity' => 'integer|min:1']);
}"
    >
        <tk:error name="items[]" />
        <tk:error name="address[city]" />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            <tk:button size="sm" wire:click="checkItems">Check items</tk:button>
            <tk:button size="sm" wire:click="checkAddress">Check address</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:close" wire:click="clear">Clear</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A summary of all errors"
        preview-class="grid gap-4 max-w-md"
        php="public string $email = '';

public string $password = '';

public function save(): void
{
    $this->validate(['email' => 'required|email', 'password' => 'required|min:8']);
}"
    >
        <form wire:submit="save">
            <tk:error.group title="Please fix the following" />

            <tk:input name="email" />
            <tk:input
                name="password"
                type="password"
            />

            {{-- demo --}}
            <div class="mt-4 flex flex-wrap gap-2">
                <tk:button type="submit" size="sm">Save</tk:button>
                <tk:button size="sm" variant="ghost" icon="mdi:close" wire:click="clear">Clear</tk:button>
            </div>
            {{-- /demo --}}
        </form>
    </x-showcase.example>

    <x-showcase.example title="A message of your own" preview-class="grid gap-3">
        <tk:error
            message="The file is too large."
            icon="mdi:file-alert-outline"
        />

        <tk:error>
            Your session expired.
            <a
                href="#a-message-of-your-own"
                class="underline"
            >
                Sign in again
            </a>.
        </tk:error>
    </x-showcase.example>

    <x-showcase.example
        title="Without icon"
        description="`icon` set to `false` removes the alert icon."
        preview-class="grid gap-3"
    >
        <tk:error message="This username is already taken." :icon="false" />
    </x-showcase.example>

    <x-showcase.example
        title="Sizes"
        description="`size` sets the font and the icon size, from `xs` to `3xl`."
        preview-class="grid gap-3"
    >
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:error :$size message="Payment declined ({{ $size }})." />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Summary styles"
        description="`tk:error.group` is an alert: the other attributes go to it, such as `border` or `closable`."
        preview-class="grid gap-4 max-w-md"
        php="public string $email = '';

public function subscribe(): void
{
    $this->validate(['email' => 'required|email']);
}"
    >
        <tk:error.group title="Please fix the following" border="left" closable />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            <tk:button size="sm" wire:click="subscribe">Validate email</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:close" wire:click="clear">Clear</tk:button>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the message `<div>` and `icon:` attributes to the icon."
        preview-class="grid gap-3"
    >
        <tk:error message="Your card was declined." class="font-semibold" icon="mdi:credit-card-off-outline" icon:class="text-orange-500" />
    </x-showcase.example>
</x-showcase.page>
