<?php

use Livewire\Component;

new class extends Component {
    public bool $showWelcome = true;

    public ?string $lastDismissed = null;

    public function save(): void
    {
        $this->alert()->success('Profile saved.', title: 'Done');
    }

    public function hideWelcome(): void
    {
        $this->showWelcome = false;
    }

    public function resetWelcome(): void
    {
        $this->showWelcome = true;
    }
};

?>
<x-showcase.page slug="alert">
    <x-showcase.example title="Content and actions" preview-class="grid gap-4">
        <tk:alert
            type="warning"
            title="Your trial ends in 3 days"
        >
            Add a payment method to keep your projects.

            <x-slot:actions>
                <tk:button
                    href="#content-and-actions"
                    label="Add payment method"
                />
            </x-slot:actions>
        </tk:alert>
    </x-showcase.example>

    <x-showcase.example
        title="Flashing from PHP"
        preview-class="grid gap-4"
        php="public function save(): void
{
    $this->alert()->success('Profile saved.', title: 'Done');
}"
    >
        {{-- demo --}}
        <div>
            <tk:button size="sm" icon="mdi:content-save" wire:click="save">Save profile</tk:button>
        </div>
        {{-- /demo --}}

        <tk:alert.session closable />
    </x-showcase.example>

    <x-showcase.example title="Types" description="`type` sets the color, the default icon and how the alert is announced: `info`, `success`, `warning` or `danger`." preview-class="grid gap-4">
        <tk:alert type="info" title="New feature" message="You can now export orders to CSV." />
        <tk:alert type="success" title="Payment received" message="Order #1042 was paid." />
        <tk:alert type="warning" title="Low stock" message="Only 3 units of this product are left." />
        <tk:alert type="danger" title="Sync failed" message="We could not reach the shipping provider." />
    </x-showcase.example>

    <x-showcase.example title="Variants and borders" description="`variant` is `soft` (default), `outline` or `subtle`. `border` draws a border all around, or a thick one on one side (`top`, `left`, `right`, `bottom`)." preview-class="grid gap-4">
        <tk:alert type="info" variant="outline" message="Outline keeps the box transparent with a colored border." />
        <tk:alert type="success" variant="subtle" message="Subtle uses a neutral background with a colored icon." />
        <tk:alert type="warning" border="left" message="A thick border on the left edge." />
        <tk:alert type="danger" border="top" message="A thick border on the top edge." />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets padding, font size and icon size, from `xs` to `3xl`." preview-class="grid gap-4">
        @foreach (['xs', 'sm', 'md', 'lg'] as $size)
            <tk:alert :$size type="info" :title="'Size '.$size" message="Your invoice is ready to download." />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Icons" description="`icon` takes any icon name, or `false` to hide it." preview-class="grid gap-4">
        <tk:alert type="success" icon="mdi:party-popper" title="Welcome aboard" message="Your workspace is ready." />
        <tk:alert type="warning" :icon="false" message="This alert has no icon." />
    </x-showcase.example>

    <x-showcase.example title="Progress as a fill" description="`progress` without an edge fills the alert's background as the time runs out." preview-class="grid gap-4">
        <tk:alert type="success" message="Draft saved automatically." closable duration="12s" progress />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`before-dismiss` can cancel the close and `dismissed` fires when the animation ends; both carry the `reason`. Any element with `data-tallkit-dismissible` closes the alert."
        preview-class="grid gap-4"
        php="public bool $showWelcome = true;

public ?string $lastDismissed = null;

public function hideWelcome(): void
{
    $this->showWelcome = false;
}"
    >
        @if ($showWelcome)
            <tk:alert type="info" message="Welcome aboard." closable x-on:dismissed="$wire.hideWelcome()" />
        {{-- demo --}}
        @else
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetWelcome">Show welcome again</tk:button>
        {{-- /demo --}}
        @endif

        <tk:alert message="We use cookies." x-on:dismissed="$wire.lastDismissed = 'Cookies (' + $event.detail.reason + ')'">
            <x-slot:actions>
                <tk:button size="sm" label="Got it" data-tallkit-dismissible />
            </x-slot:actions>
        </tk:alert>

        <tk:alert type="warning" message="This alert asks before closing." closable x-on:before-dismiss="if (! confirm('Close it?')) $event.preventDefault()" />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last dismissed: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastDismissed ?? '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box; prefixed attributes (`icon:`, `title:`, `message:`, `close:`) reach the inner elements. `title:level` turns the title into a heading." preview-class="grid gap-4">
        <tk:alert
            type="info"
            title="Heads up"
            title:level="2"
            title:class="uppercase tracking-wide"
            message="Maintenance tonight at 22:00."
            message:class="italic"
            icon="mdi:wrench"
            icon:class="text-sky-500"
            closable
            close:class="self-start"
        />
    </x-showcase.example>
</x-showcase.page>
