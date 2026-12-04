<?php

use Livewire\Component;

new class extends Component {
    public array $sections = ['Overview', 'Setup', 'Deploy'];

    public ?string $section = null;

    public function addSection(): void
    {
        $this->sections[] = 'Section '.(count($this->sections) + 1);
    }

    public function removeSection(): void
    {
        array_pop($this->sections);
    }

    public function filler(): string
    {
        return 'Every section of this guide holds a few paragraphs of text, so the box scrolls and the list beside it follows the section you are reading.';
    }
};

?>
<x-showcase.page slug="toc">
    <x-showcase.example title="Under a sticky header" preview-class="grid items-start gap-8 sm:grid-cols-[1fr_12rem]">
        <div id="handbook" class="relative h-64 overflow-y-auto rounded-lg border border-zinc-200 dark:border-white/10">
            <header class="sticky top-0 border-b border-zinc-200 bg-white/90 px-5 py-3 font-semibold backdrop-blur dark:border-white/10 dark:bg-zinc-900/90">Handbook</header>

            <div class="space-y-3 p-5 [&_:is(h2,h3)]:scroll-mt-20">
                <h2 id="handbook-values" class="font-semibold">Values</h2>
                {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
                <h2 id="handbook-hiring" class="font-semibold">Hiring</h2>
                {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
                <h2 id="handbook-remote" class="font-semibold">Remote work</h2>
                {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
                <h2 id="handbook-time-off" class="font-semibold">Time off</h2>
                {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            </div>
        </div>

        <tk:toc target="#handbook" />
    </x-showcase.example>

    <x-showcase.example title="Size" description="`size` scales the text like `tk:nav`." preview-class="grid items-start gap-8 sm:grid-cols-[1fr_10rem_10rem]">
        <article id="recipe" class="h-56 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-5 dark:border-white/10">
            <h2 id="recipe-ingredients" class="font-semibold">Ingredients</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="recipe-preparation" class="font-semibold">Preparation</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="recipe-serving" class="font-semibold">Serving</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
        </article>

        <tk:toc target="#recipe" size="lg" />

        <tk:toc target="#recipe" size="sm" />
    </x-showcase.example>

    <x-showcase.example title="Changed event" description="`changed` fires on the toc with the `id` of the new current heading, when the reader scrolls or clicks a link." preview-class="grid items-start gap-8 sm:grid-cols-[1fr_12rem]">
        <article id="policy" class="h-56 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-5 dark:border-white/10">
            <h2 id="policy-data" class="font-semibold">Data we collect</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="policy-use" class="font-semibold">How we use it</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="policy-rights" class="font-semibold">Your rights</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
        </article>

        <tk:toc target="#policy" x-on:changed="$wire.section = $event.detail.id" />

        {{-- demo --}}
        <p class="text-sm text-zinc-500 sm:col-span-2">Reading: <strong class="text-zinc-900 dark:text-white" x-text="$wire.section ?? '—'"></strong></p>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Livewire updates"
        description="The list is rebuilt when the target changes, after a Livewire update or `wire:navigate`. Without headings the toc renders nothing: remove every section to see it go."
        preview-class="grid items-start gap-8 sm:grid-cols-[1fr_12rem]"
        php="public array $sections = ['Overview', 'Setup', 'Deploy'];

public function addSection(): void
{
    $this->sections[] = 'Section '.(count($this->sections) + 1);
}

public function removeSection(): void
{
    array_pop($this->sections);
}"
    >
        <div class="grid gap-3">
            <article id="notes" class="h-56 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-5 dark:border-white/10">
                @forelse ($sections as $section)
                    <h2 wire:key="notes-{{ $loop->index }}" id="notes-{{ $loop->index }}" class="font-semibold">{{ $section }}</h2>
                    {{-- demo --}}<p wire:key="notes-text-{{ $loop->index }}">{{ $this->filler() }}</p>{{-- /demo --}}
                @empty
                    <p class="text-zinc-500">No sections yet.</p>
                @endforelse
            </article>

            <div class="flex gap-2">
                <tk:button size="sm" icon="mdi:plus" wire:click="addSection">Add section</tk:button>
                <tk:button size="sm" variant="ghost" icon="mdi:minus" wire:click="removeSection">Remove section</tk:button>
            </div>
        </div>

        <tk:toc target="#notes" />
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<nav>` (make it sticky there); `heading:`, `list:` and `item:` reach the label, the list and each link. Each link has `data-level` and, when current, `data-current`." preview-class="grid items-start gap-8 sm:grid-cols-[1fr_12rem]">
        <article id="api" class="h-56 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-5 dark:border-white/10">
            <h2 id="api-auth" class="font-semibold">Authentication</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h3 id="api-tokens" class="font-medium">Tokens</h3>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="api-errors" class="font-semibold">Errors</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
            <h2 id="api-limits" class="font-semibold">Rate limits</h2>
            {{-- demo --}}<p>{{ $this->filler() }}</p>{{-- /demo --}}
        </article>

        <tk:toc
            target="#api"
            class="sticky top-20"
            heading:class="uppercase tracking-wide text-xs"
            list:class="border-s border-zinc-200 dark:border-white/10"
            item:class="-ms-px border-s border-transparent ps-[calc(0.75rem+var(--tallkit-toc-depth)*0.75rem)] data-current:border-sky-500 data-current:text-sky-600 dark:data-current:text-sky-400"
        />
    </x-showcase.example>
<
</x-showcase.page>
