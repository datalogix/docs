<?php

use Livewire\Component;

new class extends Component {
};

?>
<x-showcase.page slug="footer">
    {{-- The doc's layouts fill the screen: each one sits in a box that stands in for the browser window. --}}
    <x-showcase.example title="Usage" preview-class="relative h-72 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        {{-- demo --}}
        <div class="h-full overflow-y-auto">
        {{-- /demo --}}
        <div class="min-h-screen">
            <tk:header>Acme</tk:header>

            <tk:main>Page content</tk:main>

            <tk:footer>© 2026 Acme</tk:footer>
        </div>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Centered content" preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
        <tk:footer container="lg">
            <div class="flex justify-between">
                <span>© 2026 Acme</span>
                <a href="#terms">Terms</a>
            </div>
        </tk:footer>
    </x-showcase.example>

    <x-showcase.example title="Always in view" preview-class="relative h-80 overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10 [transform:translateZ(0)]">
        {{-- demo --}}
        <div class="relative h-full overflow-y-auto">
            <div class="grid max-w-md gap-4 p-6">
                @foreach (range(1, 8) as $paragraph)
                    <tk:text size="sm" variant="subtle" label="Scroll down: the footer stays at the bottom of the box while this text moves under it." />
                @endforeach
            </div>
        {{-- /demo --}}
        <tk:footer
            sticky
            variant="inverse"
        >
            <tk:button
                variant="primary"
                label="Save changes"
            />
        </tk:footer>
        {{-- demo --}}
        </div>
        {{-- /demo --}}
    </x-showcase.example>

    <x-showcase.example title="Variants" description="`variant` sets the background: `subtle`, `strong`, `inverse`, `accent`, `ghost`, or a color name for a tinted one." preview-class="flex flex-col gap-3">
        @foreach (['subtle', 'strong', 'inverse', 'accent', 'ghost', 'green'] as $variant)
            <tk:footer :$variant class="rounded-lg py-4!">
                <span class="text-sm">© 2026 Acme · {{ $variant }}</span>
            </tk:footer>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes go to the `<footer>`; with `container`, the `container:` prefix reaches the centered column, which also holds the padding." preview-class="relative overflow-hidden rounded-lg border border-zinc-200 dark:border-white/10">
        <tk:footer container="sm" variant="strong" class="text-sm" container:class="py-4!">© 2026 Acme. All rights reserved.</tk:footer>
    </x-showcase.example>
</x-showcase.page>
