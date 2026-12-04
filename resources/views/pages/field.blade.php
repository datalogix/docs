<?php

use Livewire\Component;

new class extends Component {
    public string $coupon = '';

    public array $links = [
        1 => ['label' => 'Docs', 'url' => 'docs.acme.com'],
        2 => ['label' => 'Blog', 'url' => 'blog.acme.com'],
        3 => ['label' => 'Status', 'url' => 'status.acme.com'],
    ];

    public function applyCoupon(): void
    {
        $this->validate(['coupon' => 'required|in:WELCOME10'], ['coupon.in' => 'This coupon is not valid.']);
    }

    public function removeLink(int $id): void
    {
        unset($this->links[$id]);
    }
};

?>
<x-showcase.page slug="field">
    <x-showcase.example
        title="Field control"
        description="`tk:field.control` places `icon`, `icon-trailing`, `kbd` and `loading` around your own control, inside a row you style with `class`."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:field.wrapper id="order_lookup" label="Order lookup">
            <tk:field.control icon="mdi:magnify" kbd="/" class="h-10 items-center rounded-lg border border-zinc-200 bg-white shadow-xs dark:border-white/10 dark:bg-white/5">
                <input id="order_lookup" type="text" placeholder="Order number" class="w-full bg-transparent px-2 text-sm outline-none" />
            </tk:field.control>
        </tk:field.wrapper>
    </x-showcase.example>

    <x-showcase.example
        title="Several controls"
        description="A group joins any number of controls: here a select, an input and a button share one block."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:field.group label="Quantity">
            <tk:select name="unit" :label="false" aria-label="Unit" :options="['kg' => 'kg', 'lb' => 'lb', 'oz' => 'oz']" />
            <tk:input name="quantity" type="number" :label="false" aria-label="Quantity" clearable />
            <tk:button icon="mdi:plus" label="Add" />
        </tk:field.group>
    </x-showcase.example>

    <x-showcase.example
        title="Prefix and suffix components"
        description="`tk:field.group.prefix` and `tk:field.group.suffix` inside the group take element props, such as an `icon` or a `label`."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:field.group label="Price">
            <tk:field.group.prefix icon="mdi:currency-usd" />
            <tk:input name="amount" :label="false" aria-label="Amount" />
            <tk:field.group.suffix label="USD" />
        </tk:field.group>
    </x-showcase.example>

    <x-showcase.example
        title="Label extras"
        description="The field props add a `badge` and an `info` tooltip next to the label, and `labelAppend` puts content at its end."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:input name="vat_number" label="VAT number" badge="Optional" info="Required only for companies in the EU." :wire-model="false">
            <x-slot:labelAppend>
                <tk:link href="#example-label-extras" label="Where to find it?" class="ms-auto text-sm" />
            </x-slot:labelAppend>
        </tk:input>
    </x-showcase.example>

    <x-showcase.example
        title="Inline alignment"
        description="With `inline`, `align` chooses where the control goes: `left`, `right`, `justify-left` or `justify-right`."
        preview-class="grid gap-4 max-w-md"
    >
        @foreach (['left', 'justify-left', 'justify-right'] as $align)
            <tk:field.wrapper id="notify_{{ $align }}" label="Email notifications ({{ $align }})" help="Weekly summary of your orders." inline :$align>
                <input id="notify_{{ $align }}" type="checkbox" data-tallkit-control class="size-4" />
            </tk:field.wrapper>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Validation in a group"
        description="The error of a control with no label of its own is shown under the whole row, so the row stays aligned."
        preview-class="grid gap-4 max-w-md"
        php="public string $coupon = '';

public function applyCoupon(): void
{
    $this->validate(['coupon' => 'required|in:WELCOME10']);
}"
    >
        <form wire:submit="applyCoupon">
            <tk:field.group label="Coupon" help="Try WELCOME10.">
                <tk:input wire:model="coupon" :label="false" aria-label="Coupon" />
                <tk:button type="submit" label="Apply" />
            </tk:field.group>
        </form>
    </x-showcase.example>

    <x-showcase.example
        title="Rows from data"
        description="In a Livewire `@foreach`, put the `wire:key` on an element that wraps each row, so removing a row keeps the others as they are."
        preview-class="grid gap-3 max-w-md"
        php="public array $links = [
    1 => ['label' => 'Docs', 'url' => 'docs.acme.com'],
    // ...
];

public function removeLink(int $id): void
{
    unset($this->links[$id]);
}"
    >
        @foreach ($links as $id => $link)
            <div wire:key="link-{{ $id }}">
                <tk:field.group prefix="https://">
                    <tk:input wire:model="links.{{ $id }}.url" :label="false" aria-label="{{ $link['label'] }} URL" />
                    <tk:button icon="mdi:delete-outline" aria-label="Remove {{ $link['label'] }}" wire:click="removeLink({{ $id }})" />
                </tk:field.group>
            </div>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Sizes"
        description="`size` on the group sets the size of its label, texts, prefix and suffix; give the controls the same `size`."
        preview-class="grid gap-4 max-w-md"
    >
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:field.group :$size label="Handle ({{ $size }})" prefix="@">
                <tk:input :$size name="handle_{{ $size }}" :label="false" aria-label="Handle" />
            </tk:field.group>
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="On a group, `class` goes to the block that joins the controls and `prefix:` / `suffix:` reach the blocks."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:field.group label="Username" prefix="@" prefix:class="font-mono text-indigo-500" class="max-w-xs">
            <tk:input name="username" :label="false" aria-label="Username" input:class="font-mono" />
        </tk:field.group>
    </x-showcase.example>
</x-showcase.page>
