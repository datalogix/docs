<?php

use Livewire\Component;

new class extends Component {
    public array $payment = [
        'number' => '',
        'holder_name' => '',
        'expiration_month' => '',
        'expiration_year' => '',
        'cvv' => '',
    ];

    public ?array $paid = null;

    public int $flips = 0;

    public function useTestCard(): void
    {
        $this->payment['number'] = '4111 1111 1111 1111';
        $this->payment['holder_name'] = 'Jane Doe';
        $this->payment['expiration_month'] = '12';
        $this->payment['expiration_year'] = (string) (now()->year + 4);
    }

    public function pay(): void
    {
        $this->paid = $this->payment;
    }

    public function trackFlip(): void
    {
        $this->flips++;
    }
};

?>
<x-showcase.page slug="credit-card">
    <x-showcase.example
        title="The card with its fields"
        preview-class="grid gap-6 max-w-md"
        php="public array $payment = [
    'number' => '',
    'holder_name' => '',
    'expiration_month' => '',
    'expiration_year' => '',
    'cvv' => '',
];

public function pay(): void
{
    // ...
}"
    >
        <form wire:submit="pay">
            <tk:credit-card.form
                name="payment"
                required
            />

            <tk:button
                type="submit"
                variant="primary"
                label="Pay"
            />
        </form>

        {{-- demo --}}
        <div class="grid gap-2">
            <div>
                <tk:button size="sm" icon="mdi:credit-card-fast" wire:click="useTestCard" label="Use test card" />
            </div>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 [overflow-wrap:anywhere]">
                Received: <code class="text-zinc-900 dark:text-white">{{ $paid ? json_encode($paid) : '—' }}</code>
            </p>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Only the fields"
        preview-class="grid gap-10"
        php="public array $payment = [
    'number' => '',
    'holder_name' => '',
    'expiration_month' => '',
    'expiration_year' => '',
    'cvv' => '',
];

public function pay(): void
{
    // ...
}"
    >
        <form wire:submit="pay">
            <tk:credit-card.fields
                name="payment"
                required
            />

            <tk:button
                type="submit"
                variant="primary"
                label="Pay"
            />
        </form>

        <form
            wire:submit="pay"
            class="grid gap-8 md:grid-cols-2"
        >
            <tk:credit-card />

            <tk:credit-card.fields
                name="payment"
                required
            />
        </form>

        {{-- demo --}}
        <p class="text-sm text-zinc-500 dark:text-zinc-400 [overflow-wrap:anywhere]">
            Received: <code class="text-zinc-900 dark:text-white">{{ $paid ? json_encode($paid) : '—' }}</code>
        </p>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Expiration as one input"
        description="`expiration=input` replaces the month and year selects with one `MM/YY` input, with a mask, sent as `expiration`."
        preview-class="grid gap-6 max-w-md"
    >
        <form x-on:submit.prevent>
            <tk:credit-card.form name="quick" expiration="input" />
        </form>
    </x-showcase.example>

    <x-showcase.example
        title="Fields outside a form"
        description="`for` points the card to another element, by id or CSS selector. Split month and year fields (`cc-exp-month`, `cc-exp-year`) are combined into one expiration."
        preview-class="grid gap-6 max-w-md"
    >
        <tk:credit-card for="payment-fields" />

        <div id="payment-fields" class="grid gap-4">
            <tk:input name="payment_number" label="Card number" autocomplete="cc-number" />
            <tk:input name="payment_holder" label="Cardholder name" autocomplete="cc-name" />
            <div class="grid grid-cols-2 gap-4">
                <tk:select name="payment_month" label="Month" autocomplete="cc-exp-month" :options="['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12']" />
                <tk:select name="payment_year" label="Year" autocomplete="cc-exp-year" :options="['2027', '2028', '2029', '2030']" />
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Other brands and the back"
        description="Other brands from `type`, and `back` in `options` to start on the back face, with the `cvv`."
        preview-class="grid gap-6 sm:grid-cols-2"
    >
        @foreach ([
            ['number' => '•••• •••• •••• 4444', 'holderName' => 'John Smith', 'expirationDate' => '08/28', 'type' => 'mastercard'],
            ['number' => '•••• •••••• •0005', 'holderName' => 'Acme Inc.', 'expirationDate' => '03/29', 'type' => 'americanexpress'],
            ['number' => '•••• •••• •••• 1117', 'cvv' => '321', 'type' => 'discover', 'back' => true],
        ] as $card)
            <tk:credit-card :options="$card" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Flipped event"
        description="`flipped` fires on the card with `{ back }` in the detail each time it turns over. Click the card to flip it; it does not bubble, so listen on the tag."
        preview-class="grid gap-4 max-w-md"
        php="public int $flips = 0;

public function trackFlip(): void
{
    $this->flips++;
}"
    >
        <div x-data="{ showingBack: false }" class="grid gap-3">
            <tk:credit-card
                :options="['number' => '5555555555554444', 'holderName' => 'Jane Doe', 'expirationDate' => '05/29', 'cvv' => '123']"
                x-on:flipped="showingBack = $event.detail.back; $wire.trackFlip()"
            />

            <span class="text-sm text-zinc-500">
                Showing: <strong class="text-zinc-900 dark:text-white" x-text="showingBack ? 'back' : 'front'"></strong>,
                flips: <strong class="text-zinc-900 dark:text-white">{{ $flips }}</strong>
            </span>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Custom face"
        description="The `front-svg` slot replaces the drawing of the front. It sits in the card scope, so it can print `values.holderName` and the formatted `displayNumber()`."
        preview-class="grid gap-4 max-w-md"
    >
        <tk:credit-card :options="['number' => '4111111111111111', 'holderName' => 'Jane Doe', 'expirationDate' => '12/30']">
            <x-slot:front-svg>
                <div class="flex aspect-[750/471] flex-col justify-end gap-2 rounded-3xl bg-gradient-to-br from-zinc-900 to-indigo-900 p-8 font-mono text-white">
                    <span class="text-xl tracking-widest" x-text="displayNumber()"></span>
                    <span class="text-sm uppercase opacity-80" x-text="values.holderName"></span>
                </div>
            </x-slot:front-svg>
        </tk:credit-card>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes and attributes go to the card element; `class=max-w-xs` replaces the default width and `aria-label` names the card."
        preview-class="grid gap-4"
    >
        <tk:credit-card class="max-w-xs" aria-label="Company card" :options="['number' => '6062825624254001', 'holderName' => 'Acme Inc.', 'expirationDate' => '01/31']" />
    </x-showcase.example>
</x-showcase.page>
