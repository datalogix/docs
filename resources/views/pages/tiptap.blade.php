<?php

use Livewire\Component;

new class extends Component {
    public string $post = '<p>Hello <strong>world</strong></p>';

    public string $terms = '<p>Subscriptions renew <strong>every month</strong> until cancelled.</p>';

    public string $note = '';

    public function replacePost(): void
    {
        $this->post = '<p>Replaced on the <em>server</em>.</p>';
    }
};

?>
<x-showcase.page slug="tiptap">
    <x-showcase.example
        title="Bound to Livewire"
        php="public string $post = '<p>Hello <strong>world</strong></p>';"
        preview-class="grid gap-4"
    >
        <tk:tiptap
            wire:model="post"
            toolbar="text heading list link"
        />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            <tk:button size="sm" icon="mdi:refresh" wire:click="$refresh">Show the property</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:server" wire:click="replacePost">Set it on the server</tk:button>
        </div>
        <pre class="overflow-auto whitespace-pre-wrap break-all rounded-lg bg-zinc-100 p-3 text-xs dark:bg-white/5">{{ $post }}</pre>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Read-only"
        description="`readonly` and `disabled` lock the editor and its toolbar."
        php="public string $terms = '<p>Subscriptions renew <strong>every month</strong> until cancelled.</p>';"
        preview-class="grid gap-4"
    >
        <tk:tiptap wire:model="terms" label="Subscription terms" toolbar="text" readonly />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag when the editor is ready, with the Tiptap instance in `$event.detail.editor`, so buttons outside can run its commands (unwrapped with `Alpine.raw`, as Tiptap breaks inside a reactive proxy)."
        php="public string $note = '';"
        preview-class="grid gap-4"
    >
        <div x-data="{ editor: null }" class="grid gap-3">
            <tk:tiptap
                wire:model="note"
                label="Note"
                toolbar="text"
                x-on:rendered="editor = $event.detail.editor"
            />

            <div class="flex flex-wrap items-center gap-2">
                <tk:button size="sm" icon="mdi:calendar-today" x-bind:disabled="! editor" x-on:click="Alpine.raw(editor).chain().focus().insertContent(new Date().toLocaleDateString() + ' ').run()">Insert date</tk:button>
                <tk:button size="sm" variant="ghost" icon="mdi:eraser" x-bind:disabled="! editor" x-on:click="Alpine.raw(editor).commands.clearContent(true)">Clear</tk:button>
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="`editor:` reaches the editor box, `toolbar:` the toolbar and `toolbar-button-<command>:` a single button, such as the bold one here."
        preview-class="grid gap-4"
    >
        <tk:tiptap
            name="summary"
            label="Summary"
            toolbar="text list"
            editor:class="[&_.ProseMirror]:min-h-40"
            toolbar:class="bg-zinc-50 dark:bg-white/5"
            toolbar-button-bold:class="text-blue-600 dark:text-blue-400"
        />
    </x-showcase.example>
</x-showcase.page>
