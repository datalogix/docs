<?php

use Livewire\Component;

new class extends Component {
    public string $draft = '';

    public array $messages = [];

    public string $reply = '';

    public array $replies = [];

    public string $note = '';

    public bool $typing = false;

    public function send(): void
    {
        $this->messages[] = $this->draft;

        $this->draft = '';
    }

    public function sendReply(): void
    {
        $this->replies[] = $this->reply;

        $this->reply = '';
    }

    public function typingStarted(): void
    {
        $this->typing = true;
    }
};

?>
<x-showcase.page slug="composer">
    <x-showcase.example
        title="Sending with Enter"
        preview-class="grid gap-4 max-w-lg"
        php="public string $draft = '';

public array $messages = [];

public function send(): void
{
    $this->messages[] = $this->draft;

    $this->draft = '';
}"
    >
        <form wire:submit="send">
            <tk:composer
                wire:model="draft"
                submit
                placeholder="Write a message..."
            >
                <x-slot:actions-trailing>
                    <tk:button
                        type="submit"
                        icon="mdi:paper-airplane"
                        aria-label="Send"
                    />
                </x-slot:actions-trailing>
            </tk:composer>
        </form>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Sent: <strong class="text-zinc-900 dark:text-white">{{ count($messages) }}</strong>, last: <strong class="text-zinc-900 dark:text-white">{{ json_encode(last($messages) ?: null) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Inline"
        preview-class="grid gap-4 max-w-lg"
        php="public string $draft = '';

public array $messages = [];

public function send(): void
{
    $this->messages[] = $this->draft;

    $this->draft = '';
}"
    >
        <form wire:submit="send">
            <tk:composer
                wire:model="draft"
                inline
                submit
                :label="false"
                placeholder="Reply..."
            >
                <x-slot:actions-leading>
                    <tk:button
                        icon="mdi:plus"
                        aria-label="Attach"
                    />
                </x-slot:actions-leading>

                <x-slot:actions-trailing>
                    <tk:button
                        type="submit"
                        icon="mdi:paper-airplane"
                        aria-label="Send"
                    />
                </x-slot:actions-trailing>
            </tk:composer>
        </form>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Sent: <strong class="text-zinc-900 dark:text-white">{{ count($messages) }}</strong>, last: <strong class="text-zinc-900 dark:text-white">{{ json_encode(last($messages) ?: null) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example
        title="Submitting with Ctrl+Enter"
        description="With `submit=&quot;ctrl+enter&quot;`, Enter adds a line and Ctrl+Enter (Cmd+Enter on a Mac) submits the form."
        preview-class="grid gap-4 max-w-lg"
        php="public string $reply = '';

public array $replies = [];

public function sendReply(): void
{
    $this->replies[] = $this->reply;

    $this->reply = '';
}"
    >
        <form wire:submit="sendReply">
            <tk:composer wire:model="reply" submit="ctrl+enter" label="Reply" placeholder="Ctrl+Enter to send">
                <x-slot:actions-trailing>
                    <tk:button size="sm" type="submit" label="Send" />
                </x-slot:actions-trailing>
            </tk:composer>
        </form>

        {{-- demo --}}
        <span class="text-sm text-zinc-500">Sent: <strong class="text-zinc-900 dark:text-white">{{ count($replies) }}</strong>, last: <strong class="text-zinc-900 dark:text-white">{{ json_encode(last($replies) ?: null) }}</strong></span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Rows, sizes and states" description="`rows` sets the starting height and `max-rows` the most it grows; `size` sets the font, padding and rounding. `disabled` locks it." preview-class="grid gap-4 max-w-lg">
        <tk:composer name="summary" label="Summary" rows="4" max-rows="6" help="Starts with four rows, grows up to six." />
        <tk:composer name="small_note" label="Small" size="sm" placeholder="A short note" />
        <tk:composer name="locked_note" label="Disabled" disabled placeholder="Comments are closed" />
    </x-showcase.example>

    <x-showcase.example
        title="Typing indicator"
        description="The native events of the textarea bubble to the tag; here a debounced `input` tells Livewire the user started typing."
        preview-class="grid gap-4 max-w-lg"
        php="public string $note = '';

public bool $typing = false;

public function typingStarted(): void
{
    $this->typing = true;
}"
    >
        <tk:composer wire:model="note" label="Internal note" x-on:input.debounce.500ms="$wire.typingStarted()" />
        {{-- demo --}}
        <span class="text-sm text-zinc-500">{{ $typing ? 'Typing detected on the server.' : 'Start typing...' }}</span>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the box; `textarea:textarea:class` reaches the textarea itself and `actions-trailing:` the element around the trailing actions." preview-class="grid gap-4 max-w-lg">
        <tk:composer name="snippet" label="Snippet" class="bg-zinc-50 dark:bg-zinc-800" textarea:textarea:class="font-mono" actions-trailing:class="items-end">
            <x-slot:actions-trailing>
                <tk:button size="sm" type="submit" label="Send" />
            </x-slot:actions-trailing>
        </tk:composer>
    </x-showcase.example>
</x-showcase.page>
