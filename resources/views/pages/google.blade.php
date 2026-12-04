<?php

use Livewire\Component;

new class extends Component {
};

?>
<x-showcase.page slug="google">
    <x-showcase.example title="Usage" preview-class="grid gap-3">
        <tk:google.fonts
            :families="['Inter:wght@400;600', 'JetBrains+Mono']"
            display="swap"
        />
        <tk:google.consent />
        <tk:google.gtag />

        {{-- demo --}}
        <p class="text-lg" style="font-family: Inter">Inter 400 <strong class="font-semibold">and Inter 600</strong></p>
        <p class="text-lg" style="font-family: 'JetBrains Mono'">JetBrains Mono: order #1042</p>
        <div x-data="{ entries: [] }" x-init="entries = Array.from(window.dataLayer ?? [], (entry) => Array.from(entry).slice(0, 2).map((part) => typeof part === 'object' ? JSON.stringify(part) : part).join(' '))" class="grid gap-1 text-sm">
            <span class="font-medium text-zinc-700 dark:text-zinc-300">window.dataLayer</span>
            <template x-for="(entry, index) in entries" :key="index">
                <code class="break-all text-zinc-500" x-text="entry"></code>
            </template>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Google Tag Manager" preview-class="grid gap-3">
        <tk:google.consent />
        <tk:google.gtm id="GTM-XXXXXXX" />
        <tk:google.gtm
            id="GTM-XXXXXXX"
            noscript
        />

        {{-- demo --}}
        <p x-data class="text-sm text-zinc-500">
            Container loaded:
            <strong class="text-zinc-900 dark:text-white" x-text="(window.dataLayer ?? []).some((entry) => entry.event === 'gtm.js') ? 'yes' : 'no'"></strong>
        </p>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Cookie banner"
        description="A banner that shows only while `$tk.consent.state()` is `null` and hides itself on `tallkit:consent`. On the next pages the stored choice is applied before any Google tag runs."
        preview-class="relative grid min-h-48 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10"
    >
        <div
            x-data="{ state: $tk.consent.state(), asked: $tk.consent.state() !== null }"
            x-on:tallkit:consent.document="state = $event.detail.state; asked = true"
            class="grid place-items-center p-4"
        >
            {{-- demo --}}
            <p x-show="asked" class="text-sm text-zinc-500">
                Choice saved: <strong class="text-zinc-900 dark:text-white" x-text="state"></strong>.
                <button type="button" class="underline" x-on:click="asked = false">Ask again</button>
            </p>
            {{-- /demo --}}

            <div x-show="! asked" class="absolute inset-x-3 bottom-3 flex flex-wrap items-center gap-3 rounded-lg bg-white p-4 shadow-lg ring-1 ring-zinc-200 dark:bg-zinc-800 dark:ring-white/10">
                <p class="min-w-48 flex-1 text-sm text-zinc-600 dark:text-zinc-300">We use cookies to measure traffic and improve the store.</p>
                <tk:button size="sm" variant="ghost" x-on:click="$tallkit.consent('denied')">Reject</tk:button>
                <tk:button size="sm" variant="primary" x-on:click="$tallkit.consent('granted')">Accept</tk:button>
            </div>
        </div>
    </x-showcase.example>
</x-showcase.page>
