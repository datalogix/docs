<?php

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $search = '';

    #[Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy('name')
            ->limit(5)
            ->get();
    }
};

?>
<x-showcase.page slug="main">
    {{-- The box stands in for the browser window: scroll it to reach the footer. --}}
    <x-showcase.example
        title="Usage"
        preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        {{-- demo --}}
        <div class="h-full overflow-y-auto">
        {{-- /demo --}}
        <div class="min-h-screen">
            <tk:header>Acme</tk:header>

            <tk:main>
                <tk:heading
                    level="1"
                    label="Dashboard"
                />
            </tk:main>

            <tk:footer>© 2026 Acme</tk:footer>
        </div>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="With header, aside and footer"
        description="The header, aside and footer only need to be siblings of `tk:main` to find their places; the aside moves under the content below `lg`."
        preview-class="relative h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
    >
        <div class="h-full">
            <tk:header variant="subtle" class="border-b border-zinc-200 dark:border-white/10">
                <tk:brand name="Acme" size="sm" />
            </tk:header>

            <tk:main id="article-main">
                <tk:heading level="2" label="Release notes" />
                <tk:text label="The main area takes the space left between the header, the aside and the footer." />
            </tk:main>

            <tk:aside aria-label="Related">
                <tk:text size="sm" variant="subtle" label="Related articles" />
            </tk:aside>

            <tk:footer class="py-4!">© 2026 Acme</tk:footer>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Livewire content"
        description="The main area holds any Livewire content; here a search bound with `wire:model.live` filters the users listed under it."
        preview-class="relative h-96 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]"
        php="public string $search = '';

#[Computed]
public function users()
{
    return User::query()
        ->when($this->search, fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
        ->orderBy('name')
        ->limit(5)
        ->get();
}"
    >
        <div class="h-full">
            <tk:header variant="subtle">
                <tk:brand :logo="false" name="Team" size="sm" />
            </tk:header>

            <tk:main id="users-main" container="xs" class="grid content-start gap-4">
                <tk:input wire:model.live="search" icon="mdi:magnify" placeholder="Search users" />

                <div class="divide-y divide-zinc-200 dark:divide-white/10">
                    @forelse ($this->users as $user)
                        <tk:content icon="mdi:account" :title="$user->name" :description="$user->email" class="py-2" wire:key="user-{{ $user->id }}" />
                    @empty
                        <tk:text variant="subtle" label="No users found." />
                    @endforelse
                </div>
            </tk:main>
        </div>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes and attributes go to the `<main>`. Pass an `id` when there is more than one main area on screen; the default is `main-content`, the target of a skip link." preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
        <tk:main id="settings-main" container="sm" class="space-y-4 bg-indigo-50 dark:bg-indigo-950/40">
            <tk:heading level="2" label="Settings" />
            <tk:text label="Spacing between the children comes from space-y-4 on the main element." />
        </tk:main>
    </x-showcase.example>
</x-showcase.page>
