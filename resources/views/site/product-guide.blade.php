{{--
    A guide of a package (config/products.php), read from its docs/: see ProductDocs. Each
    ```php live block of the doc runs in an example box (x-site.example: the table and the
    whole component's code) when the package runs it: $live, rendered by ProductDocs::liveExamples
    before the page. Otherwise it shows its code.
--}}
<x-site.docs :$product :title="$guide['title']" :description="\Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($guide['intro']), ENT_QUOTES | ENT_HTML5)), 160) ?: null">
    <article>
        <header class="grid max-w-3xl gap-4">
            <p class="text-sm font-medium text-sky-600 dark:text-sky-400">{{ \App\Support\Products::get($product)['name'] }}</p>
            <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $guide['title'] }}</h1>
            @if (trim(html_entity_decode(strip_tags($guide['intro']), ENT_QUOTES | ENT_HTML5)) !== '')
                <div class="site-lead">{!! $guide['intro'] !!}</div>
            @endif
        </header>

        {{-- The text keeps to a readable width; a live example (a table) may take the whole column. --}}
        <div class="site-prose site-prose-guide mt-10">
            @foreach (preg_split('/<!--live:(\w+)-->/', $guide['html'], -1, PREG_SPLIT_DELIM_CAPTURE) as $index => $part)
                @if ($index % 2 === 0)
                    {!! $part !!}
                @elseif (isset($live[$part]))
                    <div data-live-example class="not-prose my-6 min-w-0">
                        <x-site.example
                            :code="$live[$part]['code']"
                            :preview-class="$live[$part]['preview'] ?? 'grid min-w-0 grid-cols-1 gap-3'"
                            canvas-class="p-4 sm:p-4"
                            :max-lines="isset($guide['collapsed'][$part]) ? 0 : 28"
                            demo
                        >
                            {!! $live[$part]['html'] !!}
                        </x-site.example>
                    </div>
                @else
                    {!! $guide['code'][$part] ?? '' !!}
                @endif
            @endforeach
        </div>
    </article>
</x-site.docs>
