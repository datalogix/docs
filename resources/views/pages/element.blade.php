<?php

use Livewire\Component;

new class extends Component {
    public int $archived = 0;

    public ?string $nickname = 'Ada';

    public array $folders = [
        ['label' => 'Inbox', 'icon' => 'mdi:inbox', 'count' => 12],
        ['label' => 'Starred', 'icon' => 'mdi:star-outline', 'count' => 3],
        ['label' => 'Sent', 'icon' => 'mdi:send-outline', 'count' => 0],
        ['label' => 'Drafts', 'icon' => 'mdi:file-document-edit-outline', 'count' => 1],
    ];

    public function with(): array
    {
        return ['user' => (object) ['nickname' => $this->nickname]];
    }

    public function archive(): void
    {
        $this->archived++;
    }
};

?>
<x-showcase.page slug="element">
    <x-showcase.example
        title="As a link or a button"
        php="public int $archived = 0;

public function archive(): void
{
    $this->archived++;
}"
    >
        <tk:element
            href="#inbox"
            icon="mdi:inbox"
            label="Inbox"
            badge="12"
        />

        <tk:element
            action="archive"
            icon="mdi:archive"
            label="Archive"
            kbd="E"
        />

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Archived: <strong class="text-zinc-900 dark:text-white">{{ $archived }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Rendering only when there is something to show"
        preview-class="grid gap-4 max-w-md"
        php="public ?string $nickname = 'Ada';

public function with(): array
{
    return ['user' => (object) ['nickname' => $this->nickname]];
}"
    >
        {{-- demo --}}
        <tk:input wire:model.live="nickname" label="Nickname" />
        {{-- /demo --}}

        <tk:element.wrapper
            :label="$user->nickname"
            class="text-sm"
        />
    </x-showcase.example>

    <x-showcase.example title="Parts around the label" description="`prefix` and `suffix` are muted texts, `icon-trailing` an icon after the label, `badge` a small badge, `kbd` a keyboard hint and `icon-dot` a dot over the icon (with a count when given a value).">
        <tk:element prefix="$" label="120.00" suffix="/month" />
        <tk:element icon="mdi:folder" label="Projects" icon-trailing="mdi:chevron-right" />
        <tk:element icon="mdi:inbox" label="Inbox" badge="12" />
        <tk:element icon="mdi:magnify" label="Search" kbd="⌘K" />
        <tk:element icon="mdi:bell" icon-dot label="Alerts" />
        <tk:element icon="mdi:bell" icon-dot="3" label="Mentions" />
    </x-showcase.example>

    <x-showcase.example title="External and disabled links" description="`external` opens the link in a new tab, without `wire:navigate`; a disabled link has no `href` and gets `aria-disabled`.">
        <tk:element href="https://laravel.com" external icon="mdi:open-in-new" label="Laravel" />
        <tk:element href="#example-link" disabled icon="mdi:lock" label="Locked" />
    </x-showcase.example>

    <x-showcase.example title="Tooltip and info" description="`tooltip` shows a hint on hover and names an icon-only element; `info` adds a help icon after the label with its own tooltip.">
        <tk:element icon="mdi:information" tooltip="Synced 5 minutes ago" />
        <tk:element label="Storage" info="Includes files and backups." />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        description="A list of folders from an array, each with its icon and a badge only when it has a count."
        preview-class="grid gap-2 max-w-xs"
        php="public array $folders = [
    ['label' => 'Inbox', 'icon' => 'mdi:inbox', 'count' => 12],
    ['label' => 'Starred', 'icon' => 'mdi:star-outline', 'count' => 3],
    ['label' => 'Sent', 'icon' => 'mdi:send-outline', 'count' => 0],
    ['label' => 'Drafts', 'icon' => 'mdi:file-document-edit-outline', 'count' => 1],
];"
    >
        @foreach ($folders as $folder)
            <tk:element
                href="#folder-{{ Str::slug($folder['label']) }}"
                :icon="$folder['icon']"
                :label="$folder['label']"
                :badge="$folder['count']"
                wire:key="folder-{{ $loop->index }}"
            />
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Prepend, append and slots" description="`prepend` and `append` sit at the outer ends, and any part takes a slot with markup in place of the prop.">
        <tk:element label="Order #1042">
            <x-slot:prepend>
                <tk:avatar size="xs" name="Ana Souza" />
            </x-slot:prepend>

            <x-slot:append>
                <tk:badge size="sm" color="green">Paid</tk:badge>
            </x-slot:append>
        </tk:element>

        <tk:element icon="mdi:account">
            <x-slot:label><strong>Ana</strong> replied</x-slot:label>
        </tk:element>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the element; prefixed attributes reach the parts (`icon:`, `suffix:`, `badge:`...). `content:` wraps the label in a `<span>` of its own.">
        <tk:element icon="mdi:star" label="Featured projects of the quarter" suffix="8" icon:class="text-yellow-500" suffix:class="font-mono" content:class="block truncate max-w-40" />
    </x-showcase.example>
</x-showcase.page>
