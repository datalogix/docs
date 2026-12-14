@php
    $site = \App\Support\Products::site('tallkit');
    $data = json_decode(file_get_contents(resource_path('data/blaze-benchmark.json')), true);
    $pages = \App\Packages\Tallkit\Showcase::slugs()->flip();

    $rows = collect($data['components'])
        ->map(fn (array $row) => [
            ...$row,
            'speedup' => round($row['blade_ms'] / $row['blaze_ms'], 2),
            'saved_ms' => round($row['blade_ms'] - $row['blaze_ms'], 3),
            'href' => $pages->has($row['component']) ? $site->href('/components/'.$row['component']) : null,
        ])
        ->sortByDesc('speedup')
        ->values();

    $median = round($rows->median('speedup'), 2);
    $slowest = $rows->last();
    $fastest = $rows->first();
    $bladeTotal = $rows->sum('blade_ms');
    $blazeTotal = $rows->sum('blaze_ms');
    $sameHtml = $rows->where('same_html', true)->count();
    $scale = max(2.5, ceil($fastest['speedup'] * 2) / 2);
    $x = fn (float $value) => number_format($value, 2).'×';
    $ms = fn (float $value, int $decimals = 3) => number_format($value, $decimals).' ms';
@endphp

<x-site.docs title="Blaze benchmark" description="Render time of every TALLKit component on plain Blade and on Blaze, measured on the example of each component.">
    <article class="grid gap-12">
        <header class="grid max-w-3xl gap-4">
            <p class="text-sm font-medium text-sky-600 dark:text-sky-400">Guide</p>
            <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 dark:text-white">Blaze benchmark</h1>
            <div class="site-lead"><p>
                With <a href="{{ $site->href('/docs/configuration#blaze') }}" class="underline underline-offset-2">Blaze</a> installed, the median component renders
                {{ $x($median) }} faster than on plain Blade, and the {{ $rows->count() }} examples together take {{ $ms($blazeTotal, 1) }} instead of {{ $ms($bladeTotal, 1) }}.
                The HTML is the same in both.
            </p></div>
        </header>

        <section class="grid gap-4" aria-labelledby="summary">
            <h2 id="summary" class="text-xl font-semibold text-zinc-950 dark:text-white">Summary</h2>
            <dl class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['Median gain', $x($median), 'Blade time divided by Blaze time'],
                    ['Range', number_format($slowest['speedup'], 2).'–'.$x($fastest['speedup']), 'tk:'.$slowest['component'].' to tk:'.$fastest['component']],
                    ['All examples, one render each', $ms($blazeTotal, 1), 'with Blaze, '.$ms($bladeTotal, 1).' on Blade'],
                    ['Components', (string) $rows->count(), 'one example each, from its docs'],
                ] as [$label, $value, $note])
                    <div class="rounded-xl p-5 ring-1 ring-zinc-950/5 dark:ring-white/10">
                        <dt class="text-sm text-zinc-500">{{ $label }}</dt>
                        <dd class="mt-1 text-3xl font-semibold tracking-tight whitespace-nowrap text-zinc-950 tabular-nums dark:text-white">{{ $value }}</dd>
                        <dd class="mt-1 text-sm text-zinc-500">{{ $note }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section
            class="grid gap-4"
            aria-labelledby="per-component"
            x-data="{
                rows: @js($rows->map(fn ($row) => \Illuminate\Support\Arr::only($row, ['component', 'blade_ms', 'blaze_ms', 'speedup', 'saved_ms', 'href']))),
                order: 'speedup',
                get sorted() {
                    return [...this.rows].sort((a, b) =>
                        this.order === 'component' ? a.component.localeCompare(b.component) : b[this.order] - a[this.order],
                    )
                },
            }"
        >
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="grid gap-1">
                    <h2 id="per-component" class="text-xl font-semibold text-zinc-950 dark:text-white">Gain per component</h2>
                    <p class="text-sm text-zinc-500">Times faster with Blaze. The line marks 1×, no gain.</p>
                </div>
                <div class="w-56">
                    <tk:select
                        x-model="order"
                        label="Sort by"
                        size="sm"
                        :options="['speedup' => 'Gain', 'blade_ms' => 'Time on Blade', 'saved_ms' => 'Time saved', 'component' => 'Name']"
                    />
                </div>
            </div>

            <div class="grid grid-cols-[minmax(7rem,11rem)_minmax(0,1fr)_4rem] gap-3 border-b border-zinc-950/5 pb-2 text-xs text-zinc-500 sm:grid-cols-[minmax(7rem,11rem)_minmax(0,1fr)_4rem_10rem] dark:border-white/10">
                <span>Component</span>
                <span>Gain</span>
                <span></span>
                <span class="hidden text-end sm:block">Blade → Blaze</span>
            </div>

            <ol class="grid" role="list">
                <template x-for="row in sorted" x-bind:key="row.component">
                    <li class="grid grid-cols-[minmax(7rem,11rem)_minmax(0,1fr)_4rem] items-center gap-3 rounded py-1 text-sm hover:bg-zinc-950/[.03] sm:grid-cols-[minmax(7rem,11rem)_minmax(0,1fr)_4rem_10rem] dark:hover:bg-white/5">
                        <a
                            x-bind:href="row.href"
                            x-text="'tk:' + row.component"
                            class="truncate font-mono text-xs text-zinc-700 hover:text-sky-600 dark:text-zinc-300 dark:hover:text-sky-400"
                        ></a>
                        <span class="relative h-3" aria-hidden="true">
                            <span class="absolute inset-y-0 start-0 rounded-sm bg-sky-500" x-bind:style="`width: ${(row.speedup / {{ $scale }}) * 100}%`"></span>
                            <span class="absolute -inset-y-1.5 w-px bg-zinc-950/40 dark:bg-white/50" style="inset-inline-start: {{ (1 / $scale) * 100 }}%"></span>
                        </span>
                        <span class="text-end font-medium whitespace-nowrap text-zinc-950 tabular-nums dark:text-white" x-text="row.speedup.toFixed(2) + '×'"></span>
                        <span
                            class="hidden text-end whitespace-nowrap text-zinc-500 tabular-nums sm:block"
                            x-text="row.blade_ms.toFixed(3) + ' → ' + row.blaze_ms.toFixed(3) + ' ms'"
                        ></span>
                    </li>
                </template>
            </ol>
        </section>

        <section class="site-prose max-w-3xl" aria-labelledby="method">
            <h2 id="method">How it was measured</h2>
            <ul>
                <li>Each component renders the first Blade example in the Usage section of its docs, with sample data where the example uses the app's variables (a paginator, an order, the rows of a table).</li>
                <li>One PHP process per mode, with opcache and without Xdebug, each compiling to its own folder. A first process warms up and writes the compiled views and the class cache, as an app that has served requests has them; the next one measures.</li>
                <li>The time is the best average of 5 rounds of 20 to 400 renders, with the request state reset between renders.</li>
                <li>
                    Blaze {{ $data['blaze'] }}, PHP {{ $data['php'] }}, Laravel {{ $data['laravel'] }}, measured on {{ \Illuminate\Support\Carbon::parse($data['measured_at'])->toFormattedDayDateString() }}.
                    <code>tk:stepper</code> and <code>tk:field.group</code> stay on Blade, since their children find them in Blade's component stack; what they contain uses Blaze.
                </li>
                <li>
                    The HTML is the same in both modes for {{ $sameHtml }} components; the other {{ $rows->count() - $sameHtml }}
                    ({{ $rows->where('same_html', false)->pluck('component')->map(fn ($c) => 'tk:'.$c)->join(', ') }}) print generated ids or times that change on every render, in either mode.
                </li>
                <li>The times come from a development machine: they compare the two modes, not what a production server takes.</li>
            </ul>

            <h2 id="run-it-again">Run it again</h2>
            <p>The script lives in the package repository. Blaze is not one of its dependencies, so install it for the run and restore <code>composer.json</code> and <code>composer.lock</code> afterwards:</p>
            <pre><code>composer require --dev livewire/blaze
XDEBUG_MODE=off php scripts/bench-blaze.php blaze-benchmark.json
git checkout composer.json composer.lock &amp;&amp; composer install</code></pre>
            <p>Then copy <code>blaze-benchmark.json</code> to the site's <code>resources/data/</code>.</p>
        </section>
    </article>
</x-site.docs>
