<?php

use Livewire\Component;

new class extends Component {
    public array $invoices = [
        ['number' => 'INV-1001', 'status' => 'open'],
        ['number' => 'INV-1002', 'status' => 'open'],
        ['number' => 'INV-1003', 'status' => 'paid'],
    ];

    public function payInvoice(): void
    {
        foreach ($this->invoices as $index => $invoice) {
            if ($invoice['status'] === 'open') {
                $this->invoices[$index]['status'] = 'paid';

                return;
            }
        }
    }

    public function resetInvoices(): void
    {
        $this->invoices = array_map(fn ($invoice) => ['number' => $invoice['number'], 'status' => 'open'], $this->invoices);
    }
};

?>
<x-showcase.page slug="heading">

    <x-showcase.example title="Without a level" description="Without `level` the heading is a `<p>` that only looks like a heading, for a title that should not enter the document outline.">
        <tk:heading label="Looks like a heading, reads as a paragraph" />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` moves the heading along the same scale as the other components, from `xs` to `3xl`." preview-class="grid gap-3">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $size)
            <tk:heading level="3" :$size :label="'Heading ' . $size" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Scale" description="`scale` sets how far above body text of the same size the heading is, from `smallest` to `largest` (the default)." preview-class="grid gap-3">
        @foreach (['smallest', 'small', 'default', 'large', 'largest'] as $scale)
            <tk:heading level="3" :$scale :label="ucfirst($scale)" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Strong and accent" description="`variant` also takes `strong`, a darker neutral than the default, and `accent`, the theme accent." preview-class="grid gap-3">
        <tk:heading level="3" label="Default" />
        <tk:heading level="3" variant="strong" label="Strong" />
        <tk:heading level="3" variant="accent" label="Accent" />
    </x-showcase.example>

    <x-showcase.example title="Icons, badges and info" description="The element props work on a heading: `icon`, `badge`, `suffix`, and `info` for a help icon with a tooltip." preview-class="grid gap-3">
        <tk:heading level="3" icon="mdi:home" label="Home" />
        <tk:heading level="3" badge="Beta" label="Reports" />
        <tk:heading level="3" suffix="12 items" label="Orders" />
        <tk:heading level="3" info="Totals are updated every hour." label="Revenue" />
    </x-showcase.example>

    <x-showcase.example
        title="Badge from state"
        description="The slot takes the place of `label` and the badge shows the count of open invoices, updated by the Livewire actions."
        preview-class="grid gap-4 justify-items-start"
        php="public array $invoices = [
    ['number' => 'INV-1001', 'status' => 'open'],
    ['number' => 'INV-1002', 'status' => 'open'],
    ['number' => 'INV-1003', 'status' => 'paid'],
];

public function payInvoice(): void
{
    foreach ($this->invoices as $index => $invoice) {
        if ($invoice['status'] === 'open') {
            $this->invoices[$index]['status'] = 'paid';

            return;
        }
    }
}"
    >
        @php($open = collect($invoices)->where('status', 'open')->count())

        <tk:heading level="2" :badge="$open ?: null">Open invoices</tk:heading>

        <div class="flex gap-2">
            <tk:button size="sm" icon="mdi:cash" wire:click="payInvoice" :disabled="! $open">Pay one</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:refresh" wire:click="resetInvoices">Reset</tk:button>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the heading element; `as` renders another tag, and the parts take their prefixes (`icon:`, `badge:`...)." preview-class="grid gap-3">
        <tk:heading level="2" label="Billing" class="tracking-tight" icon="mdi:credit-card" icon:class="text-zinc-400" />
        <tk:heading as="span" size="sm" label="Rendered as a span" class="uppercase tracking-wide" />
    </x-showcase.example>
</x-showcase.page>
