<?php

use Livewire\Component;

new class extends Component {
    public array $groups = [
        'Today' => ['Invoice INV-1042 paid', 'New customer: Ana Souza'],
        'Yesterday' => ['Order #981 shipped'],
        'Last week' => ['Plan changed to Business', 'Two-factor authentication enabled'],
    ];
};

?>
<x-showcase.page slug="separator">
    <x-showcase.example title="Vertical">
        <div class="flex h-6 items-center gap-4">
            <tk:link
                href="#docs"
                label="Docs"
            />
            <tk:separator vertical />
            <tk:link
                href="#blog"
                label="Blog"
            />
        </div>
    </x-showcase.example>

    <x-showcase.example title="Slot content" description="The slot takes the place of `label`, for an icon or any markup in the middle of the line." preview-class="grid gap-4 max-w-md">
        <tk:separator>
            <tk:icon name="mdi:star-four-points" class="size-4 text-zinc-400" />
        </tk:separator>
        <tk:separator>Continue with <strong class="ms-1">Acme ID</strong></tk:separator>
    </x-showcase.example>

    <x-showcase.example title="Vertical with a label" description="A label works on a vertical separator too: two lines with the text between them, one above the other.">
        <div class="flex h-24 items-center gap-4">
            <tk:text label="Left" />
            <tk:separator vertical label="or" />
            <tk:text label="Right" />
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        description="A labelled separator between each group of an activity feed."
        preview-class="grid gap-3 max-w-md"
        php="public array $groups = [
    'Today' => ['Invoice INV-1042 paid', 'New customer: Ana Souza'],
    'Yesterday' => ['Order #981 shipped'],
    'Last week' => ['Plan changed to Business', 'Two-factor authentication enabled'],
];"
    >
        @foreach ($groups as $day => $events)
            <tk:separator :label="$day" wire:key="separator-{{ $loop->index }}" />

            @foreach ($events as $event)
                <tk:text size="sm" icon="mdi:circle-small" :label="$event" />
            @endforeach
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the line (both halves when there is a label); `content:` reaches the label." preview-class="grid gap-4 max-w-md">
        <tk:separator label="or" class="bg-zinc-400 dark:bg-zinc-500" content:class="mx-3 text-xs uppercase tracking-wide" />
        <tk:separator class="h-0.5 bg-indigo-500" />
    </x-showcase.example>
</x-showcase.page>
