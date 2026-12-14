{{--
    The search of the top bar (App\Livewire\SiteSearch). The server finds and orders the results, so the
    list's own filter (Fuse) is told to keep them all: `threshold` 1. The menu's pages come when it is first opened.
--}}
<div data-site-search class="site-search">
    <tk:command.modal
        shortcut="mod.k"
        :label="$typed ? 'Results' : $site?->searchLabel()"
        :fuse-options="['threshold' => 1]"
        :no-records="$opened || $typed ? null : 'Loading…'"
        modal:x-on:opened.once="$wire.open()"
        search:placeholder="Search the docs"
        search:maxlength="{{ \App\Support\DocSearch::MAX_LENGTH }}"
        search:wire:model.live.debounce.200ms="query"
        class="w-xl max-w-[calc(100vw-2rem)]"
    >
        <button
            type="button"
            class="flex h-9 w-9 items-center gap-2 rounded-lg text-sm text-zinc-500 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/20 sm:w-56 sm:px-3 dark:text-zinc-400 dark:ring-white/10 dark:hover:ring-white/20"
        >
            <tk:icon name="mdi:magnify" class="mx-auto size-4 sm:mx-0" />
            <span class="hidden sm:inline">Search</span>
            <tk:kbd size="xs" shortcut="mod.k" class="ms-auto hidden sm:inline-flex" />
        </button>

        <x-slot:content>
            @foreach ($pages as $group => $items)
                @foreach ($items as $page)
                    <tk:listbox.item
                        wire:key="search-page-{{ $page['href'] }}"
                        :href="$page['href']"
                        :icon="$site->pageIcon($page['href'])"
                        :label="$page['label']"
                    />
                @endforeach
            @endforeach

            @foreach ($results as $result)
                <tk:listbox.item wire:key="search-result-{{ md5($query.$loop->index.$result['href']) }}" :href="$result['href']" class="h-auto py-2">
                    <span class="grid min-w-0 gap-0.5 whitespace-normal">
                        <span class="font-medium text-zinc-950 dark:text-white">{{ $result['page'] }}@if ($result['heading'] !== '') <span class="text-zinc-400">›</span> {{ $result['heading'] }}@endif</span>
                        <span class="line-clamp-2 text-xs font-normal break-words text-zinc-500 dark:text-zinc-400">{{ $result['excerpt'] }}</span>
                    </span>
                </tk:listbox.item>
            @endforeach
        </x-slot:content>
    </tk:command.modal>
</div>
