<?php

use Livewire\Component;

new class extends Component {
    public array $keys = [
        ['id' => 1, 'name' => 'Production', 'created' => 'Mar 2, 2026'],
        ['id' => 2, 'name' => 'Staging', 'created' => 'Apr 18, 2026'],
    ];

    public function create(): void
    {
        $this->keys[] = ['id' => count($this->keys) + 1, 'name' => 'Key '.(count($this->keys) + 1), 'created' => now()->format('M j, Y')];
    }
};

?>
<x-showcase.page slug="section">
    <x-showcase.example
        title="Actions, icon and badge"
        preview-class="grid gap-4"
        php="public array $keys = [
    ['id' => 1, 'name' => 'Production', 'created' => 'Mar 2, 2026'],
    ['id' => 2, 'name' => 'Staging', 'created' => 'Apr 18, 2026'],
];

public function create(): void
{
    $this->keys[] = ['id' => count($this->keys) + 1, 'name' => 'Key '.(count($this->keys) + 1), 'created' => now()->format('M j, Y')];
}"
    >
        <tk:section
            title="API keys"
            icon="mdi:key"
            badge="Beta"
            subtitle="Keys give full access to your account."
            title:level="2"
        >
            <x-slot:actions>
                <tk:button
                    icon="mdi:plus"
                    label="New key"
                    wire:click="create"
                />
            </x-slot:actions>

            <tk:table :rows="$keys" />
        </tk:section>
    </x-showcase.example>

    <x-showcase.example title="Description and lists" description="`description` adds a paragraph under the subtitle; an array `subtitle` renders as a bulleted list. `content` is placed before the slot." preview-class="grid gap-4 max-w-lg">
        <tk:section
            title="Password"
            :subtitle="['At least 8 characters', 'One number and one symbol']"
            description="You will be signed out of every other device."
            content="Changing it takes effect right away."
        >
            <tk:button size="sm" variant="primary" label="Change password" />
        </tk:section>
    </x-showcase.example>

    <x-showcase.example title="Forcing the line" description="By default the line is drawn when the header has a title with details, or actions, and there is content. `separator` draws it anyway." preview-class="grid gap-8 max-w-lg">
        <tk:section title="Members" separator>
            <tk:text label="3 members in this workspace." />
        </tk:section>
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets the text sizes and the spacing, from `xs` to `3xl`." preview-class="grid gap-8 max-w-lg">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:section :$size :title="'Size ' . $size" subtitle="Notifications and alerts." wire:key="size-{{ $size }}">
                <tk:text :$size label="Section content." />
            </tk:section>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Prepend and append" description="`prepend` goes before the title and `append` after the description, inside the header." preview-class="grid gap-4 max-w-lg">
        <tk:section title="Release 2.4" subtitle="Shipped on Nov 12, 2026.">
            <x-slot:prepend>
                <tk:badge size="sm" color="green">Latest</tk:badge>
            </x-slot:prepend>

            <x-slot:append>
                <tk:link href="#changelog" label="Read the changelog" size="sm" />
            </x-slot:append>

            <tk:text label="Faster exports and a new dark theme." />
        </tk:section>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<section>`; `title:`, `subtitle:`, `header:`, `content:` and other prefixes reach the parts." preview-class="grid gap-4">
        <tk:section
            title="Billing"
            title:level="2"
            title:size="lg"
            subtitle="Plan and payment method."
            class="rounded-lg border border-zinc-200 p-6 dark:border-white/10"
            content:class="grid grid-cols-2 gap-4"
        >
            <tk:input label="Card holder" />
            <tk:input label="Postal code" />
        </tk:section>
    </x-showcase.example>
</x-showcase.page>
