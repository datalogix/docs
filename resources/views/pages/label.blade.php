<?php

use Livewire\Component;

new class extends Component {
    //
};

?>
<x-showcase.page slug="label">
    <x-showcase.example
        title="Sizes"
        description="`size` sets the text size, from `xs` to `3xl`."
        preview-class="grid gap-3"
    >
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl'] as $size)
            <tk:label :$size label="Shipping method ({{ $size }})" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Icon"
        description="The element props work on the label: `icon` puts an icon before the text."
        preview-class="grid gap-3"
    >
        <tk:label label="Delivery address" icon="mdi:map-marker-outline" />
    </x-showcase.example>

    <x-showcase.example title="Content beside the label" preview-class="grid gap-4 max-w-md">
        <tk:input
            name="password"
            type="password"
        >
            <x-slot:label-append>
                <tk:link
                    href="#content-beside-the-label"
                    label="Forgot password?"
                />
            </x-slot:label-append>
        </tk:input>
    </x-showcase.example>

    <x-showcase.example
        title="Before and after the label"
        description="`tk:label` takes the `labelPrepend` and `labelAppend` slots itself: here an icon before the text and a counter at the end of the line."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:label label="Tags">
            <x-slot:labelPrepend>
                <tk:icon name="mdi:tag-outline" />
            </x-slot:labelPrepend>
            <x-slot:labelAppend>
                <span class="text-xs text-zinc-500">3 of 5</span>
            </x-slot:labelAppend>
        </tk:label>
    </x-showcase.example>

    <x-showcase.example
        title="Label attributes from a field"
        description="A form control passes its `label:` attributes to its label."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:input name="coupon_code" label="Coupon code" label:class="uppercase tracking-wide text-xs" />
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the element that holds the text; `container:`, `label-append:` and `info:` reach the other parts."
        preview-class="grid gap-3 max-w-md"
    >
        <tk:label label="Billing email" info="Invoices are sent here." class="text-indigo-600 dark:text-indigo-400" info:class="text-indigo-400" container:class="w-full">
            <x-slot:labelAppend>
                <span class="text-xs text-zinc-500">Required</span>
            </x-slot:labelAppend>
        </tk:label>
    </x-showcase.example>
</x-showcase.page>
