<?php

use Livewire\Component;

new class extends Component {
    public string $snippet = <<<'PHP'
        class OrderController extends Controller
        {
            public function show(Order $order): View
            {
                return view('orders.show', [
                    'order' => $order->load('customer', 'items'),
                ]);
            }
        }
        PHP;

    public bool $highlightFailed = false;

    public function with(): array
    {
        return ['snippets' => collect([
            ['id' => 1, 'language' => 'bash', 'body' => 'composer require datalogix/tallkit'],
            ['id' => 2, 'language' => 'json', 'body' => "{\n  \"theme\": \"zinc\",\n  \"accent\": \"blue\"\n}"],
            ['id' => 3, 'language' => 'css', 'body' => ".order-total {\n  font-weight: 600;\n  color: var(--color-accent);\n}"],
        ])->map(fn (array $snippet) => (object) $snippet)];
    }

    public function reportHighlightFailure(): void
    {
        $this->highlightFailed = true;
    }
};

?>
<x-showcase.page slug="highlightjs">
    <x-showcase.example
        title="Usage"
        php="public string $snippet = <<<'PHP'
    class OrderController extends Controller
    {
        public function show(Order $order): View
        { ... }
    }
    PHP;"
        preview-class="grid gap-4"
    >
        <tk:highlightjs
            language="php"
            :code="$snippet"
        />
    </x-showcase.example>

    <x-showcase.example
        title="Rendering from data"
        php="public function with(): array
{
    return ['snippets' => collect([
        ['id' => 1, 'language' => 'bash', 'body' => 'composer require datalogix/tallkit'],
        ['id' => 2, 'language' => 'json', 'body' => '{ ... }'],
        ['id' => 3, 'language' => 'css', 'body' => '.order-total { ... }'],
    ])->map(fn (array $snippet) => (object) $snippet)];
}"
        preview-class="grid gap-4"
    >
        @foreach ($snippets as $snippet)
            <tk:highlightjs
                :code="$snippet->body"
                :language="$snippet->language"
                wire:key="snippet-{{ $snippet->id }}"
            />
        @endforeach
    </x-showcase.example>

    <x-showcase.example
        title="Events"
        description="`started`, `completed` and `failed` fire on the wrapper and are listened to with the `loadable:` prefix; `loadable:silent` hides the spinner."
        php="public bool $highlightFailed = false;

public function reportHighlightFailure(): void
{
    $this->highlightFailed = true;
}"
        preview-class="grid gap-3"
    >
        <div x-data="{ ready: false }" class="grid gap-3">
            <tk:highlightjs
                language="bash"
                code="php artisan migrate --seed"
                loadable:x-on:completed="ready = true"
                loadable:x-on:failed="$wire.reportHighlightFailure()"
            />

            {{-- demo --}}
            <span class="text-sm text-zinc-500">
                Status:
                <strong class="text-zinc-900 dark:text-white" x-text="$wire.highlightFailed ? 'failed' : (ready ? 'highlighted' : 'loading')"></strong>
            </span>
            {{-- /demo --}}
        </div>
    </x-showcase.example>

    <x-showcase.example
        title="Customization"
        description="Classes go to the `<code>` element, over the theme colors. `loadable:` attributes reach the wrapper, `loadable:loading:` the spinner."
        preview-class="grid gap-4"
    >
        <tk:highlightjs
            language="js"
            code="export const total = (items) => items.reduce((sum, item) => sum + item.price, 0)"
            class="rounded-xl p-5 text-sm shadow-sm"
            loadable:class="max-w-lg"
        />
    </x-showcase.example>
</x-showcase.page>
