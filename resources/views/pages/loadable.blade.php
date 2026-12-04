<?php

use Livewire\Component;

new class extends Component {
    public int $failures = 0;

    public function reportError(): void
    {
        $this->failures++;
    }
};

?>
<x-showcase.page slug="loadable">
    <x-showcase.example title="Loading data" preview-class="grid gap-4">
        <div x-data="{ message: null }">
            <tk:loadable x-init="load(async () => { message = (await (await fetch('/fetchable-response')).json()).message })">
                <p>Message: <strong x-text="message"></strong></p>
            </tk:loadable>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Your own states" preview-class="grid gap-4">
        <div
            x-data="{
                items: [],
                attempts: 0,
                fetchItems: null,
                init() {
                    this.fetchItems = async () => {
                        await new Promise((r) => setTimeout(r, 1200))
                        if (++this.attempts === 1) throw new Error('Request timed out.')
                        this.items = ['Ada Lovelace', 'Grace Hopper', 'Alan Turing']
                    }
                },
            }"
        >
            <tk:loadable x-init="load(fetchItems)">
                <x-slot:loading>
                    <tk:skeleton class="h-24" />
                </x-slot:loading>

                <x-slot:error>
                    <p>Could not load. <button x-on:click="load(fetchItems)">Try again</button></p>
                </x-slot:error>

                <x-slot:empty>
                    <p>No items yet.</p>
                </x-slot:empty>

                <ul>
                    <template x-for="item in items" :key="item">
                        <li x-text="item"></li>
                    </template>
                </ul>
            </tk:loadable>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Error state" description="When the callback throws, the error message shows with the error's text." preview-class="grid gap-4">
        <tk:loadable x-init="load(async () => { throw new Error('The orders service is unavailable.') })">
            <p class="text-sm">Never shown.</p>
        </tk:loadable>
    </x-showcase.example>

    <x-showcase.example title="Empty state" description='`clear()` shows the empty state, "Nothing to show" by default.' preview-class="grid gap-4">
        <tk:loadable x-init="clear()">
            <p class="text-sm">Never shown.</p>
        </tk:loadable>
    </x-showcase.example>

    <x-showcase.example title="Reloading and silent" description="`load(callback, true)` reloads once without the spinner; `silent` does it for every load, keeping the previous content until the new one is ready." preview-class="grid gap-4">
        <div x-data="{ rate: 5.12, async refresh() { await new Promise((resolve) => setTimeout(resolve, 800)); this.rate = +(5 + Math.random()).toFixed(2) } }">
            <tk:loadable x-init="load(refresh)">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm">USD/BRL: <strong x-text="rate"></strong></span>
                    <tk:button size="sm" variant="outline" x-on:click="load(refresh)" label="Reload" />
                    <tk:button size="sm" variant="outline" x-on:click="load(refresh, true)" label="Reload silently" />
                </div>
            </tk:loadable>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`started`, `completed` and `failed` fire on the tag. Here `completed` flips an Alpine flag and `failed` calls a Livewire action."
        preview-class="grid gap-4"
        php="public int $failures = 0;

public function reportError(): void
{
    $this->failures++;
}"
    >
        <div x-data="{ ready: false }" class="grid gap-2">
            <tk:loadable x-init="load(async () => { await new Promise((resolve) => setTimeout(resolve, 800)) })" x-on:completed="ready = true">
                <p class="text-sm">Report loaded.</p>
            </tk:loadable>
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Ready: <strong class="text-zinc-900 dark:text-white" x-text="ready ? 'yes' : 'no'"></strong></span>
            {{-- /demo --}}
        </div>

        <div class="grid gap-2">
            <tk:loadable x-init="load(async () => { throw new Error('Invoice service is down.') })" x-on:failed="$wire.reportError()">
                <p class="text-sm">Never shown.</p>
            </tk:loadable>
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Failures reported: <strong class="text-zinc-900 dark:text-white">{{ $failures }}</strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the wrapper; `loading:`, `error:` and `empty:` reach the default states, so `loading:variant` changes the spinner." preview-class="grid gap-4">
        <div x-data="{ load3s: async () => { await new Promise((resolve) => setTimeout(resolve, 3000)) } }">
            <tk:loadable x-init="load(load3s)" class="grid min-h-24 place-items-center rounded-lg border border-dashed border-zinc-300 dark:border-white/20" loading:variant="dots" loading:class="mx-auto text-blue-500">
                <p class="text-sm">Loaded after three seconds.</p>
            </tk:loadable>
        </div>
    </x-showcase.example>
</x-showcase.page>
