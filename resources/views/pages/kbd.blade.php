<?php

use Livewire\Component;

new class extends Component {
    //
};

?>
<x-showcase.page slug="kbd">
    <x-showcase.example title="Sizes" description="`size` sets the font size and padding, from `xs` to `3xl`.">
        @foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl'] as $size)
            <tk:kbd :$size>⌘K</tk:kbd>
        @endforeach
    </x-showcase.example>

    <x-showcase.example title="Shortcut combinations" description="Several keys side by side, for a list of shortcuts.">
        <dl class="grid w-full max-w-xs gap-2 text-sm">
            @foreach (['Search' => ['⌘', 'K'], 'Save' => ['⌘', 'S'], 'Command palette' => ['⇧', '⌘', 'P']] as $action => $keys)
                <div class="flex items-center justify-between">
                    <dt class="text-zinc-600 dark:text-zinc-400">{{ $action }}</dt>
                    <dd class="flex gap-1">
                        @foreach ($keys as $key)
                            <tk:kbd :label="$key" />
                        @endforeach
                    </dd>
                </div>
            @endforeach
        </dl>
    </x-showcase.example>

    <x-showcase.example title="Customization" description="Classes and attributes go to the `<kbd>` element.">
        <tk:kbd label="Esc" class="font-mono uppercase" />
        <tk:kbd label="Enter" icon="mdi:keyboard-return" />
    </x-showcase.example>
</x-showcase.page>
