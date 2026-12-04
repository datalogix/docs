<?php

use Livewire\Component;

new class extends Component {
    public string $guide = 'installation';

    public array $docs = [
        ['slug' => 'button', 'title' => 'Button'],
        ['slug' => 'dropdown', 'title' => 'Dropdown'],
        ['slug' => 'menu', 'title' => 'Menu'],
        ['slug' => 'link', 'title' => 'Link'],
    ];
};

?>
<x-showcase.page slug="link">
    <x-showcase.example
        title="Style"
        php="public string $guide = 'installation';"
    >
        <tk:link
            href="#style"
            label="Help"
            :underline="false"
            size="sm"
            variant="subtle"
        />
        <tk:link
            route="guide"
            :parameters="$guide"
            label="View guide"
            color="blue"
        />
    </x-showcase.example>

    <x-showcase.example title="Text style" description="The props of `tk:text` work on a link: `size`, `variant` (`strong`, `subtle`, `accent`), `color` and `weight`.">
        <tk:link href="#text-style" label="Strong" variant="strong" weight />
        <tk:link href="#text-style" label="Accent" variant="accent" />
        <tk:link href="#text-style" label="Large" size="lg" />
    </x-showcase.example>

    <x-showcase.example title="Icons, badge and info" description="The element props sit around the text: `icon`, `icon-trailing`, `badge`, and `info` for a help icon with a tooltip.">
        <tk:link href="#icons-badge-and-info" icon="mdi:help-circle-outline" label="Help center" />
        <tk:link href="#icons-badge-and-info" icon-trailing="mdi:arrow-right" label="See all orders" />
        <tk:link href="#icons-badge-and-info" badge="3" label="Messages" />
        <tk:link href="#icons-badge-and-info" info="Opens the billing settings" label="Billing" />
    </x-showcase.example>

    <x-showcase.example title="Disabled and no href" description="`disabled` drops the `href` and sets `aria-disabled`. Without `href` or `route` the tag renders a `<p>` with the link style.">
        <tk:link href="/components/button" label="Disabled link" disabled />
        <tk:link label="Not a link" />
    </x-showcase.example>

    <x-showcase.example
        title="Navigation from data"
        description="Links built with `@foreach`. The one that points to the current page gets `aria-current=page` (here, Link); `exact` limits that to its own URL."
        preview-class="grid gap-2"
        php="public array $docs = [
    ['slug' => 'button', 'title' => 'Button'],
    // ...
];"
    >
        <nav class="flex flex-wrap gap-4">
            @foreach ($docs as $doc)
                <tk:link
                    wire:key="doc-{{ $doc['slug'] }}"
                    href="/components/{{ $doc['slug'] }}"
                    :label="$doc['title']"
                    :underline="false"
                    exact
                    class="aria-[current=page]:font-semibold aria-[current=page]:text-blue-600"
                />
            @endforeach
        </nav>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<a>`; prefixed attributes like `icon-trailing:` reach the icons.">
        <tk:link
            href="#customization-example"
            label="What's new"
            class="font-medium"
            icon-trailing="mdi:arrow-right"
            icon-trailing:class="size-4 text-blue-500"
        />
    </x-showcase.example>
</x-showcase.page>
