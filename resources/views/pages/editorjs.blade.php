<?php

use Livewire\Component;

new class extends Component {
    public string $post = '{"blocks":[{"type":"paragraph","data":{"text":"Hello"}}]}';

    public string $policy = '';

    public string $notes = '';

    public bool $editorReady = false;

    public function mount(): void
    {
        $this->policy = json_encode(['blocks' => [
            ['type' => 'heading', 'data' => ['text' => 'Refund policy', 'level' => 3]],
            ['type' => 'paragraph', 'data' => ['text' => 'Orders can be refunded within <i>30 days</i> of delivery.']],
        ]]);
    }

    public function replacePost(): void
    {
        $this->post = json_encode(['blocks' => [
            ['type' => 'heading', 'data' => ['text' => 'Replaced on the server', 'level' => 3]],
            ['type' => 'paragraph', 'data' => ['text' => 'The editor shows the new blocks.']],
        ]]);
    }

    public function markReady(): void
    {
        $this->editorReady = true;
    }
};

?>
<x-showcase.page slug="editorjs">
    <x-showcase.example
        title="Bound to Livewire"
        php="public string $post = '{&quot;blocks&quot;:[{&quot;type&quot;:&quot;paragraph&quot;,&quot;data&quot;:{&quot;text&quot;:&quot;Hello&quot;}}]}';"
        preview-class="grid gap-4"
    >
        <tk:editorjs
            wire:model="post"
            label="Body"
            toolbar="text heading list"
        />

        {{-- demo --}}
        <div class="flex flex-wrap gap-2">
            <tk:button size="sm" icon="mdi:refresh" wire:click="$refresh">Show the property</tk:button>
            <tk:button size="sm" variant="ghost" icon="mdi:server" wire:click="replacePost">Set it on the server</tk:button>
        </div>
        <pre class="max-h-40 overflow-auto whitespace-pre-wrap break-all rounded-lg bg-zinc-100 p-3 text-xs dark:bg-white/5">{{ $post }}</pre>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Read-only"
        description="`readonly` or `disabled` open the editor in read-only mode: the blocks are shown but cannot be changed."
        php="public string $policy = ''; // Editor.js JSON, set in mount()"
        preview-class="grid gap-4"
    >
        <tk:editorjs wire:model="policy" label="Refund policy" readonly />
    </x-showcase.example>

    <x-showcase.example
        title="Placeholder and help"
        description="Editor.js settings go in `options`, such as its `placeholder`. The field props (`description`, `help`) work as on any field."
        php="public string $notes = '';"
        preview-class="grid gap-4"
    >
        <tk:editorjs
            wire:model="notes"
            label="Notes"
            description="Visible to the whole team."
            help="Click the + button on an empty line to add a block."
            toolbar="text list"
            :options="['placeholder' => 'Write the delivery notes...']"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag when the editor is ready, with the instance in `$event.detail.editor`. `editor:x-on:failed` listens to load errors on the editor box."
        php="public bool $editorReady = false;

public function markReady(): void
{
    $this->editorReady = true;
}"
        preview-class="grid gap-4"
    >
        <div x-data="{ failed: false }" class="grid gap-3">
            <tk:editorjs
                name="feedback"
                label="Feedback"
                toolbar="text"
                x-on:rendered="$wire.markReady()"
                editor:x-on:failed="failed = true"
            />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Status:
                <strong class="text-zinc-900 dark:text-white" x-text="failed ? 'failed' : ($wire.editorReady ? 'ready' : 'loading')"></strong>
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes on the tag go to the field control; `editor:` attributes reach the editor box, with its border and padding."
        preview-class="grid gap-4"
    >
        <tk:editorjs
            name="draft"
            label="Draft"
            toolbar="text heading"
            editor:class="min-h-48 bg-zinc-50 dark:bg-white/5"
        />
    </x-showcase.example>
</x-showcase.page>
