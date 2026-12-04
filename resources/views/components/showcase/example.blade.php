{{--
    One live example: a section with its heading and description, then a tk:preview with the rendered
    example and, under it, the Blade source that produced it; with `php` (the properties and methods
    the example uses), the whole Livewire single-file component (App\Support\ExampleCode).
    `source` is filled in at compile time with the code written inside the tag (see AppServiceProvider).
    The first example of a page is its demo: shown under the title, without a heading (a doc's
    text for it goes under the example).

    On a page whose TALLKit doc has Usage examples, the page renders those (showcase/page) and the
    examples written in the page are extras: each is kept aside (`showcase.extras`), takes the place
    of the doc example with the same title (showing the doc's text, so it should show the same case,
    working with Livewire state), or comes after them. The page passes `live` (false
    shows the code only), `description-html`, `demo` and `doc` for the doc examples.

    <x-showcase.example title="Colors" description="A `color` gives a soft background.">
        <tk:badge color="green">Paid</tk:badge>
    </x-showcase.example>
--}}
@props([
    'title',
    'description' => null,
    'source' => '',
    'php' => null,
    'previewClass' => 'flex flex-wrap items-center gap-3',
    'center' => false,
    'descriptionHtml' => null,
    'live' => true,
    'demo' => null,
    'doc' => false,
])

@aware(['slug' => null])

@php
    $blade = base64_decode($source);
    $php = $php !== null ? html_entity_decode($php, ENT_QUOTES | ENT_HTML5) : null;
    // PHP with no markup (a placeholder(), a call from a method) is shown as it is, not as a component.
    $phpOnly = $php && trim($blade) === '';
    $code = $phpOnly ? $php : ($php ? \App\Support\ExampleCode::livewire($php, $blade) : $blade);
    $language = $phpOnly ? 'php' : ($php ? 'php-template' : 'html');
    // The page's own sections (showcase/page) use these ids: an example titled the same gets another one.
    // A doc title may hold code (`tk:html`): shown as plain text.
    $label = str_replace('`', '', $title);
    $id = Str::slug($label);
    $id = in_array($id, ['reference', 'props', 'slots', 'events', 'customization', 'accessibility', 'behavior-notes', 'related'], true) ? $id.'-example' : $id;
    // Doc examples (`doc`) come from the page itself; @aware can still see its data there.
    $extra = ! $doc && $slug && (\App\Support\ComponentDocs::get($slug)['examples'] ?? []);
    $index = (app()->bound('showcase.examples') ? app('showcase.examples') : 0) + 1;
    app()->instance('showcase.examples', $index);
    $demo ??= ! $extra && $index === 1;

    // An extra in place of a doc example keeps the doc's text: it shows the same case working.
    $replaced = $extra ? collect(\App\Support\ComponentDocs::get($slug)['examples'])->firstWhere('title', $title) : null;

    if ($replaced) {
        [$description, $descriptionHtml] = [null, $replaced['description']];
        // In place of the doc's demo, it is the demo.
        $demo = $demo || $replaced === \App\Support\ComponentDocs::get($slug)['examples'][0];
    }
@endphp

@php
    if ($extra) {
        ob_start();
    }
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
            @elseif ($description)
                <p class="site-inline max-w-3xl leading-7">
                    {!! \App\Support\ComponentDocs::inline(html_entity_decode($description, ENT_QUOTES | ENT_HTML5)) !!}
                </p>
            @endif
        </div>
    @endunless

    @if ($live)
        {{-- tk:preview with :code: the code shown is the one captured here (or the Livewire file), not its own capture. --}}
        <tk:preview
            :code="$code"
            :$language
            title="Blade"
            max-lines="28"
            :$center
        >
            <div @class([$previewClass, 'w-full' => ! $center])>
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

@php
    if ($extra) {
        $extras = app()->bound('showcase.extras') ? app('showcase.extras') : [];
        $extras[$title] = ob_get_clean();
        app()->instance('showcase.extras', $extras);
    }
@endphp
