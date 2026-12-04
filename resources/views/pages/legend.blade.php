<?php

use Livewire\Component;

new class extends Component {
    //
};

?>
<x-showcase.page slug="legend">
    <x-showcase.example
        title="Sizes"
        description="`size` comes from `tk:heading`, from `xs` to `3xl`; `scale` sets how far above body text it is."
        preview-class="grid gap-3"
    >
        @foreach (['sm', 'md', 'lg', 'xl'] as $size)
            <fieldset>
                <tk:legend :$size label="Payment method ({{ $size }})" />
            </fieldset>
        @endforeach

        <fieldset>
            <tk:legend size="md" scale="smallest" label="Payment method (scale smallest)" />
        </fieldset>
    </x-showcase.example>

    <x-showcase.example
        title="Variants and colors"
        description="`variant` picks the neutral color (`strong`, `subtle`, `accent`) and `color` any palette color."
        preview-class="grid gap-3"
    >
        @foreach (['strong', 'subtle', 'accent'] as $variant)
            <fieldset>
                <tk:legend :$variant label="Notifications ({{ $variant }})" />
            </fieldset>
        @endforeach

        <fieldset>
            <tk:legend color="red" icon="mdi:alert-outline" label="Danger zone" />
        </fieldset>
    </x-showcase.example>

    <x-showcase.example
        title="Dimmed when disabled"
        description="Inside a disabled `tk:fieldset` the legend is dimmed together with the fields."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:fieldset disabled>
            <tk:legend label="Team plan" badge="Upgrade to edit" />

            <tk:input name="seats" label="Seats" type="number" />
        </tk:fieldset>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<legend>`; the parts take the element prefixes, such as `icon:class`."
        preview-class="grid gap-3"
    >
        <fieldset>
            <tk:legend label="Billing" size="sm" variant="subtle" icon="mdi:receipt-text-outline" icon:class="text-indigo-500" class="uppercase tracking-wide" />
        </fieldset>
    </x-showcase.example>
</x-showcase.page>
