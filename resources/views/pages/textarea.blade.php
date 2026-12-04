<?php

use Livewire\Component;

new class extends Component {
    public string $bio = '';

    public string $message = '';

    public string $notes = '';

    public string $token = 'eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJvcmRlci0xMDQyIn0.4pX9v2';

    public string $review = '';

    public function save(): void
    {
        $this->validate([
            'review' => 'required|min:20',
        ]);
    }
};

?>
<x-showcase.page slug="textarea">
    <x-showcase.example title="Label and texts" description="The field props work as on any control: `label`, `description`, `help` and `placeholder`." preview-class="grid gap-4 max-w-md">
        <tk:textarea
            name="delivery_instructions"
            label="Delivery instructions"
            description="Shown to the courier on the shipping label."
            help="Leave empty if there is nothing special."
            placeholder="Ring the bell twice..."
        />
    </x-showcase.example>

    <x-showcase.example title="Rows and resize" description="`rows` sets the height; `resize` allows `none`, `vertical`, `horizontal` or `both`." preview-class="grid gap-4 max-w-md">
        <tk:textarea name="short_note" label="Short note" rows="2" resize="none" />
        <tk:textarea name="long_note" label="Long note" rows="5" resize="both" />
    </x-showcase.example>

    <x-showcase.example
        title="Growing with the text"
        preview-class="grid gap-4 max-w-md"
        php="public string $message = '';"
    >
        <tk:textarea
            wire:model="message"
            rows="2"
            max-rows="8"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Height from the content"
        description="`rows=&quot;auto&quot;` lets the browser size the box to its content, with no limit."
        preview-class="grid gap-4 max-w-md"
        php="public string $notes = '';"
    >
        <tk:textarea wire:model="notes" label="Notes" rows="auto" placeholder="Grows with the text" />
    </x-showcase.example>

    <x-showcase.example
        title="Copy button"
        preview-class="grid gap-4 max-w-md"
        php="public string $token = 'eyJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJvcmRlci0xMDQyIn0.4pX9v2';"
    >
        <tk:textarea
            name="token"
            :value="$token"
            readonly
            copyable
        />
    </x-showcase.example>

    <x-showcase.example title="Sizes" description="`size` scales the text and the padding." preview-class="grid gap-4 max-w-md">
        @foreach (['sm', 'md', 'lg'] as $size)
            <tk:textarea :$size name="size_{{ $size }}" :label="false" aria-label="Size {{ $size }}" rows="2" placeholder="Size {{ $size }}" />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Validation"
        description="After a failed validation the message shows under the box, which turns red; the counter stays next to it."
        preview-class="grid gap-4 max-w-md"
        php="public string $review = '';

public function save(): void
{
    $this->validate(['review' => 'required|min:20']);
}"
    >
        <form wire:submit="save" class="grid gap-4">
            <tk:textarea name="review" label="Your review" maxlength="500" />
            <div>
                <tk:button type="submit" icon="mdi:send">Publish review</tk:button>
            </div>
        </form>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="`textarea:class` styles the `<textarea>` itself and `counter:class` the counter; classes on the tag go to the box around it." preview-class="grid gap-4 max-w-md">
        <tk:textarea
            name="sql_query"
            label="SQL query"
            maxlength="1000"
            textarea:class="font-mono text-sm"
            counter:class="text-xs text-indigo-500"
            placeholder="SELECT * FROM orders"
        />
    </x-showcase.example>
</x-showcase.page>
