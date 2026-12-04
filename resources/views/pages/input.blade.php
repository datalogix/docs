<?php

use Livewire\Component;

new class extends Component {
    public string $email = '';

    public string $search = '';

    public string $customer_name = '';

    public string $apiKey = 'sk_live_51HxQe2d8f7a9c0b1';

    public string $lastAction = '';

    public string $coupon = 'SUMMER24';

    public string $sku = 'SKU-00421';

    public function with(): array
    {
        return ['key' => 'sk_live_51HxQe2d8f7a9c0b1'];
    }

    public function updatedSearch(): void
    {
        // Slows the request down so the spinner shows.
        usleep(500_000);
    }

    public function save(): void
    {
        $this->validate([
            'customer_name' => 'required|min:3',
        ]);
    }
};

?>
<x-showcase.page slug="input">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public string $search = '';"
    >
        <tk:input
            wire:model.live.debounce.300ms="search"
            icon="mdi:magnify"
            placeholder="Search..."
            :label="false"
            aria-label="Search"
            loading
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">$search: <strong class="text-zinc-900 dark:text-white">{{ $search ?: '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Extras inside the box"
        preview-class="grid gap-4 max-w-md"
        php="public function with(): array
{
    return ['key' => 'sk_live_51HxQe2d8f7a9c0b1'];
}"
    >
        <tk:input
            name="api_key"
            :value="$key"
            readonly
            copyable
        />
        <tk:input
            name="price"
            prefix="R$"
            suffix=",00"
        />
        <tk:input
            name="code"
            clearable
            kbd="/"
        />
    </x-showcase.example>

    <x-showcase.example title="Label and texts" description="`label`, `description` and `help` sit around the control; `badge` and `info` go next to the label. `placeholder` set to `true` reuses the label." preview-class="grid gap-4 max-w-md">
        <tk:input
            name="company"
            label="Company"
            description="The legal name, as shown on invoices."
            help="You can change it later in the settings."
            badge="Optional"
            info="Used on every document we send."
            placeholder
            :wire-model="false"
        />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the text, the padding and the icons, from `xs` to `3xl`." preview-class="grid gap-4 max-w-md">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
            <tk:input :$size name="size_{{ $size }}" :label="false" aria-label="Size {{ $size }}" placeholder="Size {{ $size }}" icon="mdi:account" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Trailing icon" description="`icon-trailing` puts an icon at the end of the box, as `icon` does at the start." preview-class="grid gap-4 max-w-md">
        <tk:input name="website" icon="mdi:web" icon-trailing="mdi:open-in-new" placeholder="https://example.com" />
    </x-showcase.example>

    <x-showcase.example title="A mask of your own" description="`mask` on the tag formats what is typed, taking precedence over the mask guessed from the name." preview-class="grid gap-4 max-w-md">
        <tk:input name="zip_code" mask="99999-999" placeholder="00000-000" />
    </x-showcase.example>

    <x-showcase.example
        title="Clear and copy events"
        description="The clear button fires `cleared` and the copy button `copied` on the input; both bubble."
        preview-class="grid gap-4 max-w-md"
        php="public string $coupon = 'SUMMER24';

public string $apiKey = 'sk_live_51HxQe2d8f7a9c0b1';

public string $lastAction = '';"
    >
        <tk:input wire:model="coupon" label="Coupon" clearable x-on:cleared="$wire.lastAction = 'Coupon cleared'" />
        <tk:input wire:model="apiKey" label="API key" readonly copyable x-on:copied="$wire.lastAction = 'Key copied'" />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white" x-text="$wire.lastAction || '—'"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Validation"
        description="After a failed validation the message shows under the field, the box turns red and the input gets `aria-invalid`."
        preview-class="grid gap-4 max-w-md"
        php="public string $customer_name = '';

public function save(): void
{
    $this->validate(['customer_name' => 'required|min:3']);
}"
    >
        <form wire:submit="save" class="grid gap-4">
            <tk:input name="customer_name" help="At least 3 characters." />
            <div>
                <tk:button type="submit" icon="mdi:content-save">Save customer</tk:button>
            </div>
        </form>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box; `input:class` styles the `<input>` itself and prefixed attributes (`icon:`, `clearable:`) reach the inner parts." preview-class="grid gap-4 max-w-md" php="public string $sku = 'SKU-00421';">
        <tk:input
            wire:model="sku"
            label="SKU"
            icon="mdi:barcode"
            icon:class="text-indigo-500"
            class="max-w-xs"
            input:class="font-mono tracking-wider"
            clearable
            clearable:tooltip="Clear SKU"
        />
    </x-showcase.example>
</x-showcase.page>
