<?php

use Livewire\Component;

new class extends Component {
    public ?string $section = null;

    public array $openSections = ['account'];

    public array $faqList = [
        ['id' => 1, 'question' => 'Can I change my plan later?', 'answer' => 'Yes. Upgrades apply right away and downgrades at the end of the billing period.'],
        ['id' => 2, 'question' => 'Do you offer refunds?', 'answer' => 'Annual plans can be refunded within 30 days of purchase.'],
        ['id' => 3, 'question' => 'Is my data backed up?', 'answer' => 'Every database is backed up daily and kept for 14 days.'],
    ];

    public function with(): array
    {
        return ['faqs' => collect($this->faqList)->map(fn (array $faq) => (object) $faq)];
    }
};

?>
<x-showcase.page slug="accordion">
    <x-showcase.example
        title="One open at a time, bound to Livewire"
        php="public ?string $section = null;"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:accordion
            exclusive
            wire:model="section"
        >
            <tk:accordion.item
                name="billing"
                label="Billing"
            >
                Your invoices are issued on the first day of each month.
            </tk:accordion.item>
            <tk:accordion.item
                name="shipping"
                label="Shipping"
            >
                Orders leave the warehouse within two business days.
            </tk:accordion.item>
        </tk:accordion>

        {{-- demo --}}
        <div class="flex flex-wrap items-center gap-2">
            <tk:button size="sm" wire:click="$set('section', 'shipping')">Open shipping from the server</tk:button>
            <span class="text-sm text-zinc-500">$section: <strong class="text-zinc-900 dark:text-white" x-text="$wire.section ?? 'null'"></strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        php="public array $faqList = [
    ['id' => 1, 'question' => 'Can I change my plan later?', 'answer' => '...'],
    ['id' => 2, 'question' => 'Do you offer refunds?', 'answer' => '...'],
    ['id' => 3, 'question' => 'Is my data backed up?', 'answer' => '...'],
];

public function with(): array
{
    return ['faqs' => collect($this->faqList)->map(fn (array $faq) => (object) $faq)];
}"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:accordion>
            @foreach ($faqs as $faq)
                <tk:accordion.item
                    :label="$faq->question"
                    wire:key="faq-{{ $faq->id }}"
                >
                    {{ $faq->answer }}
                </tk:accordion.item>
            @endforeach
        </tk:accordion>
    </x-showcase.example>
    <x-showcase.example title="Border and sizes" description="`border` draws a frame around the accordion (`solid`, `dashed` or `dotted`) and `size` sets padding, font size and radius." preview-class="grid gap-6 max-w-xl">
        <tk:accordion border size="sm">
            <tk:accordion.item label="Small, bordered" expanded>Compact spacing for dense panels.</tk:accordion.item>
            <tk:accordion.item label="Another item">More content.</tk:accordion.item>
        </tk:accordion>

        <tk:accordion border="dashed" size="lg">
            <tk:accordion.item label="Large, dashed border">Roomier spacing for top-level sections.</tk:accordion.item>
            <tk:accordion.item label="Another item">More content.</tk:accordion.item>
        </tk:accordion>
    </x-showcase.example>

    <x-showcase.example title="Reversed and disabled" description="`reversed` puts the chevron before the label; `disabled` on an item (or on the accordion) blocks its header." preview-class="grid gap-4 max-w-xl">
        <tk:accordion reversed>
            <tk:accordion.item label="Getting started" expanded>Create a project and invite your team.</tk:accordion.item>
            <tk:accordion.item label="Enterprise settings" disabled>Available on the Enterprise plan.</tk:accordion.item>
            <tk:accordion.item label="API access">Generate tokens in your account settings.</tk:accordion.item>
        </tk:accordion>
    </x-showcase.example>

    <x-showcase.example
        title="Several open, bound"
        description="Without `exclusive`, the bound property is an array of the open names."
        php="public array $openSections = ['account'];"
        preview-class="grid gap-4 max-w-xl"
    >
        <tk:accordion wire:model="openSections">
            <tk:accordion.item name="account" label="Account">Name, email and language.</tk:accordion.item>
            <tk:accordion.item name="team" label="Team">Members and roles.</tk:accordion.item>
            <tk:accordion.item name="billing" label="Billing">Plan and invoices.</tk:accordion.item>
        </tk:accordion>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Open: <strong class="text-zinc-900 dark:text-white" x-text="$wire.openSections.join(', ') || '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="Items fire `opened` and `closed`; the accordion fires `changed` with the item elements in `$event.detail.items`. Listen on the tag itself."
        preview-class="grid gap-4 max-w-xl"
    >
        <div x-data="{ open: 0, last: '—' }" class="grid gap-3">
            <tk:accordion x-on:changed="open = $event.detail.items.filter((item) => item.hasAttribute('data-open')).length">
                <tk:accordion.item label="Orders" x-on:opened="last = 'Orders opened'" x-on:closed="last = 'Orders closed'">Your recent orders.</tk:accordion.item>
                <tk:accordion.item label="Customers" x-on:opened="last = 'Customers opened'" x-on:closed="last = 'Customers closed'">Your customers.</tk:accordion.item>
            </tk:accordion>

            {{-- demo --}}
            <span class="text-sm text-zinc-500">Open items: <strong class="text-zinc-900 dark:text-white" x-text="open"></strong> · Last event: <strong class="text-zinc-900 dark:text-white" x-text="last"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Nested" description="An accordion inside an item; it inherits the props set on the item that holds it." preview-class="grid gap-4 max-w-xl">
        <tk:accordion border>
            <tk:accordion.item label="Settings" expanded>
                <tk:accordion size="sm">
                    <tk:accordion.item label="General">Site name and timezone.</tk:accordion.item>
                    <tk:accordion.item label="Advanced">Cache and webhooks.</tk:accordion.item>
                </tk:accordion>
            </tk:accordion.item>
            <tk:accordion.item label="Integrations">Connected apps.</tk:accordion.item>
        </tk:accordion>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`trigger:` attributes go to the header button and `content:` to the panel; `collapse` takes `x-collapse` modifiers." preview-class="grid gap-4 max-w-xl">
        <tk:accordion collapse="duration.500ms">
            <tk:accordion.item label="Billing" trigger:class="font-semibold" content:class="text-zinc-500">
                Your invoices are issued on the first day of each month.
            </tk:accordion.item>
        </tk:accordion>
    </x-showcase.example>
</x-showcase.page>
