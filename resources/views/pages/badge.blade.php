<?php

use Livewire\Component;

new class extends Component {
    public array $tagList = [];

    public string $status = 'all';

    public ?string $dismissedTip = null;

    public function mount(): void
    {
        $this->resetTags();
    }

    public function with(): array
    {
        return ['tags' => collect($this->tagList)->map(fn (array $tag) => (object) $tag)];
    }

    public function filter(string $status): void
    {
        $this->status = $status;
    }

    public function dismissTip(string $tip): void
    {
        $this->dismissedTip = $tip;
    }

    public function removeTag(int $id): void
    {
        $this->tagList = array_values(array_filter($this->tagList, fn (array $tag) => $tag['id'] !== $id));
    }

    public function resetTags(): void
    {
        $this->tagList = [
            ['id' => 1, 'slug' => 'laravel', 'name' => 'Laravel'],
            ['id' => 2, 'slug' => 'livewire', 'name' => 'Livewire'],
            ['id' => 3, 'slug' => 'alpine', 'name' => 'Alpine.js'],
            ['id' => 4, 'slug' => 'tailwind', 'name' => 'Tailwind CSS'],
        ];
    }
};

?>
<x-showcase.page slug="badge">
    <x-showcase.example title="Colors" description="Any palette color gives a soft background with darker text. `accent` follows the theme accent and `inverse` flips with the color scheme.">
        @foreach (['red', 'orange', 'amber', 'green', 'teal', 'sky', 'blue', 'indigo', 'violet', 'pink', 'zinc', 'accent', 'inverse'] as $color)
            <tk:badge :$color>{{ ucfirst($color) }}</tk:badge>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` sets font size, padding and icon size, from `xs` to `3xl`.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl'] as $size)
            <tk:badge :$size color="blue" icon="mdi:star">{{ $size }}</tk:badge>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Icons, kbd and suffix" description="The element props work on a badge: `icon`, `icon-trailing`, `kbd` and `suffix` sit around the text.">
        <tk:badge color="green" icon="mdi:check">Paid</tk:badge>
        <tk:badge color="amber" icon-trailing="mdi:chevron-down">Pending</tk:badge>
        <tk:badge kbd="⌘K">Search</tk:badge>
        <tk:badge color="sky" suffix="12">Messages</tk:badge>
    </x-showcase.example>

    <x-showcase.example
        title="Link or action"
        php="public string $status = 'all';

public function filter(string $status): void
{
    $this->status = $status;
}"
    >
        <tk:badge href="#link-or-action" color="green">Paid</tk:badge>
        <tk:badge wire:click="filter('paid')" color="green">Paid</tk:badge>
        <div x-data="{ open: false }" class="contents">
            <tk:badge x-on:click="open = true">3 filters</tk:badge>
            {{-- demo --}}
            <span class="text-sm text-zinc-500">Status: <strong class="text-zinc-900 dark:text-white">{{ $status }}</strong>, panel: <strong class="text-zinc-900 dark:text-white" x-text="open ? 'open' : 'closed'"></strong></span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example title="Disabled" description="`disabled` turns a link or action badge off: the link loses its `href` and gets `aria-disabled`, the button gets `disabled`.">
        <tk:badge href="#disabled" color="green" disabled>Paid</tk:badge>
        <tk:badge x-on:click="alert('Never runs')" color="red" disabled>Overdue</tk:badge>
    </x-showcase.example>

    <x-showcase.example
        title="Closable"
        php="public ?string $dismissedTip = null;

public function dismissTip(string $tip): void
{
    $this->dismissedTip = $tip;
}"
    >
        <tk:badge closable x-on:dismissed="$wire.dismissTip('shipping')">Free shipping this week</tk:badge>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Dismissed: <strong class="text-zinc-900 dark:text-white">{{ $dismissedTip ?? '—' }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Close icon and confirmation" description="`closable` takes an icon for the close button, and `before-dismiss` can cancel the dismissal with `$event.preventDefault()`.">
        <tk:badge closable="mdi:check" color="green">Done</tk:badge>
        <tk:badge closable color="amber" x-on:before-dismiss="if (! confirm('Remove?')) $event.preventDefault()">Asks first</tk:badge>
    </x-showcase.example>

    <x-showcase.example
        title="Tags from data"
        php="public array $tagList = [/* ['id' => 1, 'slug' => 'laravel', 'name' => 'Laravel'], ... */];

public function with(): array
{
    return ['tags' => collect($this->tagList)->map(fn (array $tag) => (object) $tag)];
}

public function removeTag(int $id): void
{
    $this->tagList = array_values(array_filter($this->tagList, fn (array $tag) => $tag['id'] !== $id));
}"
    >
        @foreach ($tags as $tag)
            <tk:badge wire:key="tag-{{ $tag->id }}" href="#tag-{{ $tag->slug }}" closable close:wire:click="removeTag({{ $tag->id }})">
                {{ $tag->name }}
            </tk:badge>
        @endforeach

        {{-- demo --}}
        <tk:button size="xs" variant="ghost" icon="mdi:refresh" wire:click="resetTags">Reset</tk:button>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Long text" description="A long text is cut with an ellipsis when the badge has no room; the close button stays visible.">
        <div class="w-48">
            <tk:badge closable>A very long badge label that cannot fit in here</tk:badge>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the badge; prefixed attributes (`icon:`, `close:`, `content:`) reach the inner elements.">
        <tk:badge color="blue" class="uppercase" icon="mdi:star" icon:class="text-yellow-500" closable close:tooltip="Unpin">
            Pinned
        </tk:badge>
    </x-showcase.example>
</x-showcase.page>
