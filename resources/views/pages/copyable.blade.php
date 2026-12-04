<?php

use Livewire\Component;

new class extends Component {
    public string $notes = "line 1\nline 2";

    public array $keyList = [
        ['id' => 1, 'name' => 'Production', 'value' => 'pk_live_51HxQ2a8Kd'],
        ['id' => 2, 'name' => 'Staging', 'value' => 'pk_test_93JmZ7c1Lp'],
        ['id' => 3, 'name' => 'Local', 'value' => 'pk_test_04Bv6nR2Ts'],
    ];

    public int $copies = 0;

    public function with(): array
    {
        return ['keys' => collect($this->keyList)->map(fn (array $key) => (object) $key)];
    }

    public function logCopy(): void
    {
        $this->copies++;
    }
};

?>
<x-showcase.page slug="copyable">
    <x-showcase.example
        title="Bound to Livewire"
        preview-class="grid gap-4 max-w-md"
        php="public string $notes = &quot;line 1\nline 2&quot;;"
    >
        <tk:textarea
            wire:model="notes"
            copyable="Copy notes"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Bound value: <strong class="whitespace-pre-line text-zinc-900 dark:text-white" x-text="$wire.notes"></strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4 max-w-md"
        php="public array $keyList = [
    ['id' => 1, 'name' => 'Production', 'value' => 'pk_live_51HxQ2a8Kd'],
    // ...
];

public function with(): array
{
    return ['keys' => collect($this->keyList)->map(fn (array $key) => (object) $key)];
}"
    >
        <ul>
            @foreach ($keys as $key)
                <li wire:key="key-{{ $key->id }}">
                    {{ $key->name }}
                    <tk:copyable
                        :content="$key->value"
                        :aria-label="'Copy '.$key->name.' key'"
                    />
                </li>
            @endforeach
        </ul>
    </x-showcase.example>

    <x-showcase.example title="Looks" description="`tk:copyable` is a `tk:button` with `variant` `none`, so `variant`, `size` and `tooltip` pass through; `icon` and `icon-trailing` replace the two icons.">
        <tk:copyable variant="outline" label="Copy" content="ORDER-1042" />
        <tk:copyable variant="primary" size="sm" label="Copy code" content="WELCOME10" tooltip="Code copied!" />
        <tk:copyable icon="mdi:link-variant" icon-trailing="mdi:check" content="https://example.com/orders/1042" aria-label="Copy order link" />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`copied` and `failed` bubble from the copied element: listen on the `tk:input`. With `content` they fire on the button itself, so here `@copied` calls a Livewire action."
        preview-class="grid gap-4 max-w-md"
        php="public int $copies = 0;

public function logCopy(): void
{
    $this->copies++;
}"
    >
        <div x-data="{ copied: 0, failed: 0 }" class="grid gap-3">
            <tk:input name="coupon" label="Coupon (empty fails)" placeholder="Type a coupon..." copyable @copied="copied++" @failed="failed++" />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Copied <strong class="text-zinc-900 dark:text-white" x-text="copied"></strong>,
                failed <strong class="text-zinc-900 dark:text-white" x-text="failed"></strong>
            </span>
            {{-- /demo --}}
        </div>

        <div class="flex items-center gap-3">
            <tk:copyable variant="outline" label="Copy token" content="tok_7Hn2Qa" @copied="$wire.logCopy()" />
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Livewire count: <strong class="text-zinc-900 dark:text-white">{{ $copies }}</strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="From a field, `copyable:` attributes reach the copy button; on `tk:copyable`, `icon:` and `icon-trailing:` reach the icons." preview-class="grid gap-4 max-w-md">
        <tk:input name="secret" label="Secret" value="sk_live_a1b2c3d4e5" copyable copyable:class="text-blue-600" copyable:tooltip="Key copied" />
        <div>
            <tk:copyable label="Copy" content="sk_live_a1b2c3d4e5" icon:class="text-amber-500" icon-trailing:class="text-green-600" />
        </div>
    </x-showcase.example>
</x-showcase.page>
