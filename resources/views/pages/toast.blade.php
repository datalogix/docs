<?php

use Livewire\Component;

new class extends Component {
    public int $archived = 0;

    public function save(): void
    {
        $this->toast()->success('Profile saved.');
    }

    public function notify(string $type): void
    {
        $messages = [
            'success' => ['Order #1042 was paid.', 'Payment received'],
            'error' => ['The card was declined.', 'Payment failed'],
            'info' => ['A new version is available.', 'Update'],
            'warning' => ['Only 3 units left in stock.', 'Low stock'],
        ];

        $this->toast()->{$type}(...$messages[$type]);
    }

    public function archive(): void
    {
        $this->archived++;

        $this->toast(
            message: 'Message archived.',
            type: 'info',
            duration: 8000,
            position: 'top-center',
            actions: [['label' => 'Undo', 'method' => 'unarchive']],
        );
    }

    public function unarchive(): void
    {
        $this->archived--;
    }

    public function export(): string
    {
        usleep(1500000);

        return 'orders.csv';
    }
};

?>
<x-showcase.page slug="toast">
    <x-showcase.example
        title="Usage"
        php="public function save(): void
{
    // ...
    $this->toast()->success('Profile saved.');
}"
    >
        <tk:button
            wire:click="save"
            label="Save"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Options and actions"
        php="public int $archived = 0;

public function archive(): void
{
    $this->archived++;

    $this->toast(
        message: 'Message archived.',
        type: 'info',
        duration: 8000,
        position: 'top-center',
        actions: [['label' => 'Undo', 'method' => 'unarchive']],
    );
}

public function unarchive(): void
{
    $this->archived--;
}"
    >
        <tk:button
            wire:click="archive"
            label="Archive"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Archived: <strong class="text-zinc-900 dark:text-white">{{ $archived }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Loading and promises"
        php="public function export(): string
{
    // ...
    return 'orders.csv';
}"
    >
        <tk:button
            x-on:click="
                $tallkit
                    .toast()
                    .promise($wire.export(), { loading: 'Exporting...', success: 'Export ready', error: 'Export failed' })
            "
            label="Export"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Types"
        description="`success()`, `error()`, `info()` and `warning()` set the `type`: the icon, the color and how it is announced. They take the `message` and the `title`."
        php="public function notify(string $type): void
{
    $messages = [
        'success' => ['Order #1042 was paid.', 'Payment received'],
        'error' => ['The card was declined.', 'Payment failed'],
        'info' => ['A new version is available.', 'Update'],
        'warning' => ['Only 3 units left in stock.', 'Low stock'],
    ];

    $this->toast()->{$type}(...$messages[$type]);
}"
    >
        @foreach (['success' => 'mdi:check-circle', 'error' => 'mdi:alert-circle', 'info' => 'mdi:information', 'warning' => 'mdi:alert'] as $type => $icon)
            <tk:button variant="outline" :$icon wire:click="notify('{{ $type }}')" :label="ucfirst($type)" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Positions" description="`position` picks the corner: `top-left`, `top-center`, `top-right`, `bottom-left`, `bottom-center` or `bottom-right`.">
        @foreach (['top-left', 'top-center', 'top-right', 'bottom-left', 'bottom-center', 'bottom-right'] as $position)
            <tk:button size="sm" variant="outline" x-on:click="$tallkit.toast({ message: 'Shown at {{ $position }}.', position: '{{ $position }}' })" :label="$position" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Inverted and without a timer" description="`invert` gives a dark card in light mode and a light one in dark mode; `duration: false` keeps the toast until it is closed.">
        <tk:button variant="outline" x-on:click="$tallkit.toast({ title: 'Heads up', message: 'Dark card in light mode.', invert: true })" label="Inverted" />
        <tk:button variant="outline" x-on:click="$tallkit.toast({ message: 'Stays until closed.', duration: false })" label="Without timer" />
    </x-showcase.example>

    <x-showcase.example title="Loading until closed" description="`loading()` returns the toast's id; the spinner stays until `close(id)`.">
        <tk:button
            variant="outline"
            x-on:click="const id = $tallkit.toast().loading('Syncing customers...'); setTimeout(() => $tallkit.toast().close(id), 2000)"
            label="Loading for 2 seconds"
        />
    </x-showcase.example>

    <x-showcase.example title="Skipping duplicates" description="The area's `dedupe(options)` skips a toast with the same title and type shown within the last 2 seconds: click several times and only one appears.">
        <tk:button
            variant="outline"
            x-on:click="Alpine.$data(document.querySelector('[x-data^=toast]')).dedupe({ title: 'Saved', type: 'success' })"
            label="Save (deduped)"
        />
    </x-showcase.example>
</x-showcase.page>
