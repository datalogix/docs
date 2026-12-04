<?php

use Livewire\Component;

new class extends Component {
    public string $post = '<p>Hello <strong>world</strong></p>';

    public string $terms = '<p>Payment is due within <strong>30 days</strong> of the invoice date.</p>';

    public string $note = '';

    public function replacePost(): void
    {
        $this->post = '<p>Replaced on the <em>server</em>.</p>';
    }
};

?>
<x-showcase.page slug="quill">
    <x-showcase.example
        title="Bound to Livewire"
        php="public string $post = '<p>Hello <strong>world</strong></p>';"
        preview-class="grid gap-4"
    >
        <tk:quill
            wire:model="post"
            label="Body"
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
        title="Read-only and disabled"
        description="`readonly` and `disabled` lock the editor and its toolbar; the content stays visible."
        php="public string $terms = '<p>Payment is due within <strong>30 days</strong> of the invoice date.</p>';"
        preview-class="grid gap-4"
    >
        <tk:quill wire:model="terms" label="Payment terms" toolbar="text" readonly />
        <tk:quill wire:model="terms" label="Archived terms" toolbar="text" disabled />
    </x-showcase.example>

    <x-showcase.example
        title="Placeholder and help"
        description="Quill settings go in `options`, such as its `placeholder`. The field props (`description`, `help`) work as on any field."
        php="public string $note = '';"
        preview-class="grid gap-4"
    >
        <tk:quill
            wire:model="note"
            label="Internal note"
            description="Only your team sees this note."
            help="Paste images straight into the text."
            toolbar="text list"
            :options="['placeholder' => 'Write a note about this customer...']"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag when the editor is ready, with the Quill instance in `$event.detail.editor`. `editor:x-on:failed` listens to load errors."
        preview-class="grid gap-4"
    >
        <div x-data="{ failed: false, words: 0 }" class="grid gap-3">
            <tk:quill
                name="bio"
                label="Bio"
                toolbar="text"
                x-on:rendered="const quill = $event.detail.editor; quill.on('text-change', () => words = quill.getText().trim().split(/\s+/).filter(Boolean).length)"
                editor:x-on:failed="failed = true"
            />
            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                <span x-show="failed">Quill could not be loaded.</span>
                <span x-show="! failed"><strong class="text-zinc-900 dark:text-white" x-text="words"></strong> words</span>
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes on the tag go to the field control; `editor:` attributes reach the editor box, with its border and focus ring."
        preview-class="grid gap-4"
    >
        <tk:quill
            name="summary"
            label="Summary"
            toolbar="text heading"
            editor:class="[&_.ql-editor]:min-h-48 bg-zinc-50 dark:bg-white/5"
        />
    </x-showcase.example>
</x-showcase.page>
