{{--
    One example, on a TALLKit component page (packages/tallkit showcase/page) or in a package's guide
    (site/product-guide): a section with its heading and description, then a tk:preview with the
    rendered example and, under it, its Blade source (`source`, base64); with `php` (the properties
    and methods the example uses), the whole Livewire single-file component (App\Support\ExampleCode);
    or the `code` given as it is (a Livewire component). `live` false shows the code only. A `demo`
    has no heading: the first example of a component page, or one in the text of a guide.
--}}
@props([
    'title' => '',
    'source' => '',
    'code' => null,
    'php' => null,
    'previewClass' => 'flex flex-wrap items-center gap-3',
    'center' => false,
    // The box's own classes (`canvas:class`): a wide example (a table) takes less padding.
    'canvasClass' => null,
    'descriptionHtml' => null,
    'live' => true,
    'demo' => false,
    // The code's height in lines before it folds behind an "Expand" button: 0 folds it whole.
    'maxLines' => 28,
])

@php
    $blade = base64_decode($source);
    // PHP with no markup (a placeholder(), a call from a method) is shown as it is, not as a component.
    $phpOnly = $php && trim($blade) === '';
    $language = $code !== null || ($php && ! $phpOnly) ? 'php-template' : ($phpOnly ? 'php' : 'html');
    $code ??= $phpOnly ? $php : ($php ? \App\Support\ExampleCode::livewire($php, $blade) : $blade);
    // The page's own sections (showcase/page) use these ids: an example titled the same gets another one.
    // A doc title may hold code (`tk:html`): shown as plain text.
    $label = str_replace('`', '', $title);
    $id = Str::slug($label);
    $id = in_array($id, ['reference', 'props', 'slots', 'events', 'customization', 'accessibility', 'behavior-notes', 'related'], true) ? $id.'-example' : $id;
@endphp

<section class="grid grid-cols-1 gap-4">
    @unless ($demo)
        <div class="grid gap-2">
            <tk:heading
                level="2"
                :$label
                :$id
                anchor
                class="text-xl font-semibold tracking-tight text-zinc-950 dark:text-white"
            />

            @if ($descriptionHtml)
                <div class="site-prose max-w-3xl">{!! $descriptionHtml !!}</div>
            @endif
        </div>
    @endunless

    @if ($live)
        {{-- tk:preview with :code: the code shown is the one captured here (or the Livewire file), not its own capture. --}}
        <tk:preview
            :code="$code"
            :$language
            title="Blade"
            :max-lines="$maxLines"
            :$center
            :canvas:class="$canvasClass"
        >
            {{-- A link of an example (`/orders?status=paid`, with wire:navigate too) only shows what it is: it doesn't leave the page. Nor does a classic form (one without wire:submit) when it is sent. --}}
            <div
                @class([$previewClass, 'w-full' => ! $center])
                x-data
                x-on:click.capture="if ($event.target.closest('a[href]')?.getAttribute('href').startsWith('#') === false) { $event.preventDefault(); $event.stopPropagation() }"
                x-on:submit.capture="if (! [...$event.target.attributes].some((attribute) => attribute.name.startsWith('wire:submit'))) $event.preventDefault()"
            >
                {{ $slot }}
            </div>
        </tk:preview>
    @elseif ($code !== '')
        <tk:code
            :code="$code"
            :$language
            title="Blade"
            copyable
            max-lines="28"
        />
    @endif

    {{-- The demo has no heading: the text a doc gives it goes under the example. --}}
    @if ($demo && $descriptionHtml)
        <div class="site-prose max-w-3xl">{!! $descriptionHtml !!}</div>
    @endif
</section>
