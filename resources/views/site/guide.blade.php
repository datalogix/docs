<x-site.docs :title="$guide['title']" :description="\Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($guide['intro']), ENT_QUOTES | ENT_HTML5)), 160) ?: null">
    <article class="max-w-3xl">
        <header class="grid gap-4">
            <p class="text-sm font-medium text-sky-600 dark:text-sky-400">Guide</p>
            <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $guide['title'] }}</h1>
            @if (trim(html_entity_decode(strip_tags($guide['intro']), ENT_QUOTES | ENT_HTML5)) !== '')
                <div class="site-lead">{!! $guide['intro'] !!}</div>
            @endif
        </header>

        <div class="site-prose mt-10">
            {!! $guide['html'] !!}
        </div>
    </article>
</x-site.docs>
