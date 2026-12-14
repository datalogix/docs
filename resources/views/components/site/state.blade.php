{{--
    The state of a live example (App\Packages\Tallkit\LiveExamples): each public property and its value,
    under the example. Read from $wire, so a field bound without .live shows its value as it is typed; an
    upload (a livewire-file: reference in the browser) keeps the server's value.
--}}
@props(['state' => []])

@if ($state)
    <dl data-example-state class="flex basis-full flex-wrap gap-x-4 gap-y-1 border-t border-zinc-950/5 pt-3 font-mono text-xs text-zinc-500 dark:border-white/10">
        @foreach ($state as $name => $value)
            <div class="flex min-w-0 gap-1.5">
                <dt>${{ $name }}</dt>
                <dd
                    class="truncate text-zinc-900 dark:text-zinc-200"
                    x-data
                    x-text="((text) => text === undefined || /livewire-files?:/.test(text) ? @js($value) : (text.length > 120 ? text.slice(0, 120) + '...' : text))(JSON.stringify($wire[@js($name)]))"
                >{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
@endif
