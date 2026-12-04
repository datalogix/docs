<?php

use Livewire\Component;

new class extends Component {
    public array $fileList = [];

    public ?string $lastAction = null;

    public function mount(): void
    {
        $this->resetFiles();
    }

    public function with(): array
    {
        return ['files' => collect($this->fileList)->map(fn (array $file) => (object) $file)];
    }

    public function copy(): void
    {
        $this->lastAction = 'Copy';
    }

    public function paste(): void
    {
        $this->lastAction = 'Paste';
    }

    public function rename(): void
    {
        $this->lastAction = 'Rename';
    }

    public function archive(): void
    {
        $this->lastAction = 'Archive';
    }

    public function download(int $id): void
    {
        $this->lastAction = 'Downloaded '.collect($this->fileList)->firstWhere('id', $id)['name'];
    }

    public function delete(int $id): void
    {
        $file = collect($this->fileList)->firstWhere('id', $id);

        $this->fileList = array_values(array_filter($this->fileList, fn (array $f) => $f['id'] !== $id));
        $this->lastAction = 'Deleted '.$file['name'];
    }

    public function resetFiles(): void
    {
        $this->fileList = [
            ['id' => 1, 'name' => 'Q3 report.pdf'],
            ['id' => 2, 'name' => 'Team photo.png'],
            ['id' => 3, 'name' => 'Customers.xlsx'],
        ];
    }
};

?>
<x-showcase.page slug="context">
    <x-showcase.example
        title="Usage"
        demo
        preview-class="grid gap-4"
        php="public function copy(): void
{
    // ...
}

public function paste(): void
{
    // ...
}"
    >
        <tk:context>
            <div class="grid h-40 place-items-center rounded-lg border border-dashed">Right-click here</div>

            <tk:menu>
                <tk:menu.item
                    icon="mdi:content-copy"
                    wire:click="copy"
                >
                    Copy
                </tk:menu.item>
                <tk:menu.item
                    icon="mdi:clipboard"
                    wire:click="paste"
                >
                    Paste
                </tk:menu.item>
            </tk:menu>
        </tk:context>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        preview-class="grid gap-4 max-w-md"
        php="public array $fileList = [
    ['id' => 1, 'name' => 'Q3 report.pdf'],
    // ...
];

public function with(): array
{
    return ['files' => collect($this->fileList)->map(fn (array $file) => (object) $file)];
}

public function download(int $id): void
{
    // ...
}

public function delete(int $id): void
{
    // ...
}"
    >
        <div class="grid gap-2">
            @foreach ($files as $file)
                <tk:context wire:key="file-{{ $file->id }}">
                    <div class="rounded border p-2">{{ $file->name }}</div>

                    <tk:menu>
                        <tk:menu.item
                            icon="mdi:download"
                            wire:click="download({{ $file->id }})"
                        >
                            Download
                        </tk:menu.item>
                        <tk:menu.separator />
                        <tk:menu.item
                            icon="mdi:trash"
                            variant="danger"
                            wire:click="delete({{ $file->id }})"
                        >
                            Delete
                        </tk:menu.item>
                    </tk:menu>
                </tk:context>
            @endforeach
        </div>

        {{-- demo --}}
        <div class="flex items-center gap-3">
            <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetFiles">Reset</tk:button>
            <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="A button as the trigger"
        php="public function rename(): void
{
    // ...
}

public function archive(): void
{
    // ...
}"
    >
        <tk:context>
            <tk:button icon="mdi:dots-horizontal">Options</tk:button>

            <tk:menu>
                <tk:menu.item wire:click="rename">Rename</tk:menu.item>
                <tk:menu.item wire:click="archive">Archive</tk:menu.item>
            </tk:menu>
        </tk:context>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Last action: <strong class="text-zinc-900 dark:text-white">{{ $lastAction ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Position and align"
        description="`position` picks the side of the pointer the menu opens on and `align` how it lines up with it. A menu that does not fit moves to a side that does."
        preview-class="grid gap-4 sm:grid-cols-2"
    >
        <tk:context position="top" align="end" class="flex w-full">
            <div class="grid h-28 flex-1 place-items-center rounded-lg border border-dashed border-zinc-300 text-sm text-zinc-500 dark:border-white/20">
                Opens above, to the left
            </div>

            <tk:menu>
                <tk:menu.item icon="mdi:star-outline">Favorite</tk:menu.item>
                <tk:menu.item icon="mdi:share-variant-outline">Share</tk:menu.item>
            </tk:menu>
        </tk:context>

        <tk:context position="right" align="center" class="flex w-full">
            <div class="grid h-28 flex-1 place-items-center rounded-lg border border-dashed border-zinc-300 text-sm text-zinc-500 dark:border-white/20">
                Opens to the right, centered
            </div>

            <tk:menu>
                <tk:menu.item icon="mdi:star-outline">Favorite</tk:menu.item>
                <tk:menu.item icon="mdi:share-variant-outline">Share</tk:menu.item>
            </tk:menu>
        </tk:context>
    </x-showcase.example>

    <x-showcase.example title="Events" description="`opened` and `closed` are dispatched on the tag itself. The component's own state is called `opened`, so name your counters differently.">
        <div x-data="{ opens: 0, closes: 0 }" class="flex flex-wrap items-center gap-3">
            <tk:context x-on:opened="opens++" x-on:closed="closes++">
                <div class="rounded-lg border border-dashed border-zinc-300 px-4 py-3 text-sm text-zinc-500 dark:border-white/20">Right-click here</div>

                <tk:menu>
                    <tk:menu.item icon="mdi:content-copy">Copy</tk:menu.item>
                </tk:menu>
            </tk:context>

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Opened <strong class="text-zinc-900 dark:text-white" x-text="opens"></strong> times,
                closed <strong class="text-zinc-900 dark:text-white" x-text="closes"></strong> times
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes on the tag go to the `inline-flex` wrapper (here `flex w-full` to fill the row). Classes and `animation` for the menu go on the `tk:menu`." preview-class="grid gap-4">
        <tk:context class="flex w-full">
            <div class="grid h-32 flex-1 place-items-center rounded-lg bg-zinc-100 text-sm text-zinc-500 dark:bg-white/5">
                Right-click here
            </div>

            <tk:menu class="min-w-48" animation="fade">
                <tk:menu.item icon="mdi:content-copy" kbd="⌘C">Copy</tk:menu.item>
                <tk:menu.item icon="mdi:content-cut" kbd="⌘X">Cut</tk:menu.item>
                <tk:menu.item icon="mdi:content-paste" kbd="⌘V">Paste</tk:menu.item>
            </tk:menu>
        </tk:context>
    </x-showcase.example>
</x-showcase.page>
