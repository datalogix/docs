<?php

use Livewire\Component;

new class extends Component {
    public string $post = '<p>Hello <strong>world</strong></p>';

    public string $terms = '<p>Orders can be returned within <strong>30 days</strong> of delivery.</p>';

    public function replacePost(): void
    {
        $this->post = '<p>Replaced on the <em>server</em>.</p>';
    }
};

?>
<x-showcase.page slug="tinymce">
    <x-showcase.example
        title="Bound to Livewire"
        php="public string $post = '<p>Hello <strong>world</strong></p>';"
        preview-class="grid gap-4"
    >
        <tk:tinymce
            wire:model="post"
            toolbar="text list link"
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
        description="`readonly` or `disabled` switch the editor to read-only mode. With `toolbar` set to `none` only the content is left."
        php="public string $terms = '<p>Orders can be returned within <strong>30 days</strong> of delivery.</p>';"
        preview-class="grid gap-4"
    >
        <tk:tinymce wire:model="terms" label="Return policy" toolbar="none" readonly :options="['height' => 160]" />
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`rendered` fires on the tag when the editor is ready, and again after it is created for a color scheme change, with the instance in `$event.detail.editor`."
        preview-class="grid gap-4"
    >
        <div x-data="{ editor: null }" class="grid gap-3">
            <tk:tinymce
                name="message"
                label="Message"
                toolbar="text"
                :options="['height' => 200]"
                x-on:rendered="editor = $event.detail.editor"
            />

            <div class="flex items-center gap-3">
                <tk:button size="sm" icon="mdi:format-bold" x-bind:disabled="! editor" x-on:click="editor.execCommand('Bold'); editor.focus()">Bold</tk:button>
                {{-- demo --}}
                <span class="text-sm text-zinc-500" x-text="editor ? 'Ready' : 'Loading...'"></span>
                {{-- /demo --}}
            </div>
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes on the tag go to the field control; `editor:` attributes reach the editor box. The field props (`description`, `help`) work as on any field."
        preview-class="grid gap-4"
    >
        <tk:tinymce
            name="bio"
            label="Bio"
            description="Shown on your public profile."
            toolbar="text link"
            :options="['height' => 200]"
            editor:class="shadow-sm"
        />
    </x-showcase.example>
</x-showcase.page>
