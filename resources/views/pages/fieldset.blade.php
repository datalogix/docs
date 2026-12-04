<?php

use Livewire\Component;

new class extends Component {
    public string $street = '';

    public string $city = '';

    public bool $sameAsBilling = true;

    public array $shipping = ['street' => '', 'city' => ''];
};

?>
<x-showcase.page slug="fieldset">
    <x-showcase.example
        title="Usage"
        preview-class="grid gap-4 max-w-md"
        php="public string $street = '';

public string $city = '';"
    >
        <tk:fieldset
            label="Address"
            description="Where we ship your order"
        >
            <tk:input
                wire:model="street"
                label="Street"
            />
            <tk:input
                wire:model="city"
                label="City"
            />
        </tk:fieldset>
    </x-showcase.example>

    <x-showcase.example
        title="Sizes"
        description="`size` sets the size of the title and the description, from `xs` to `3xl`."
        preview-class="grid gap-8 max-w-md"
    >
        @foreach (['sm', 'md', 'lg', 'xl'] as $size)
            <tk:fieldset :$size label="Contact ({{ $size }})" description="How we reach you about the order." />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Disabling a whole section"
        preview-class="grid gap-4 max-w-md"
        php="public bool $sameAsBilling = true;

public array $shipping = ['street' => '', 'city' => ''];"
    >
        <tk:fieldset
            label="Shipping"
            :disabled="$sameAsBilling"
        >
            <tk:input
                wire:model="shipping.street"
                label="Street"
            />
            <tk:input
                wire:model="shipping.city"
                label="City"
            />
        </tk:fieldset>

        {{-- demo --}}
        <tk:checkbox wire:model.live="sameAsBilling" label="Same as billing" />
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Own legend"
        description="Without `label` and `description` no legend is rendered; place a `tk:legend` in the slot for a title of your own."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:fieldset>
            <tk:legend label="Notifications" icon="mdi:bell-outline" />
            <tk:checkbox name="notify_orders" label="Order updates" />
            <tk:checkbox name="notify_promotions" label="Promotions" />
        </tk:fieldset>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<fieldset>`; `label:` and `description:` attributes reach the title and the description."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:fieldset
            label="Emergency contact"
            description="Only used if we cannot reach you."
            class="rounded-lg border border-zinc-200 p-4 dark:border-white/10"
            label:class="text-indigo-600 dark:text-indigo-400"
            description:class="italic"
        >
            <tk:input name="contact_name" label="Name" />
            <tk:input name="contact_phone" label="Phone" />
        </tk:fieldset>
    </x-showcase.example>
</x-showcase.page>
