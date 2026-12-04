<?php

use Livewire\Component;

new class extends Component {
    public string $company = 'Acme';
};

?>
<x-showcase.page slug="brand">

    <x-showcase.example title="Name only" description="`:logo=false` skips the logo files and shows the name alone.">
        <tk:brand :logo="false" name="Acme Inc." />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the height of the logo, the size of the name and the spacing, from `xs` to `3xl`." preview-class="grid justify-items-start gap-4">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:brand :$size name="Acme" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Link target and badge" description="`href` changes where the brand leads, and the element props such as `badge` render after the name.">
        <tk:brand href="#link-target-and-badge" name="Acme" badge="Beta" />
    </x-showcase.example>

    <x-showcase.example
        title="Name from state"
        description="The name is a plain prop, so it follows Livewire state. Type a company name to update the brand."
        php="public string $company = 'Acme';"
        preview-class="grid gap-4 max-w-md"
    >
        <tk:input wire:model.live="company" label="Company" />
        <tk:brand :name="$company" />
    </x-showcase.example>

    <x-showcase.example title="Long names" description="A long name is cut with an ellipsis when the brand has no room, as in a narrow sidebar.">
        <div class="w-64 rounded-lg border border-zinc-200 p-4 dark:border-white/10">
            <tk:brand size="lg" name="A very long company name that does not fit" />
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the link; `logo:`, `image:`, `image-dark:` and `name:` reach the inner elements.">
        <tk:brand name="Acme" logo:class="h-12" image:class="rounded-full" name:class="uppercase tracking-wide" />
    </x-showcase.example>
</x-showcase.page>
