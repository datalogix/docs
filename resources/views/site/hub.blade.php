{{-- The page listing every package (config/products.php): shown at the root of any host no package claims, each linking to its path there. --}}
<x-site.shell title="Packages" description="Documentation of the Datalogix packages for Laravel.">
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <header class="grid max-w-2xl gap-4">
            <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 sm:text-5xl dark:text-white">Datalogix packages</h1>
            <p class="site-lead">Open-source packages for Laravel apps, each with its guides and reference.</p>
        </header>

        <ul class="mt-12 grid gap-4 sm:grid-cols-2">
            @foreach (\App\Support\Products::all() as $key => $package)
                <li class="relative grid content-start gap-4 rounded-2xl p-6 ring-1 ring-zinc-950/5 transition hover:ring-zinc-950/15 dark:ring-white/10 dark:hover:ring-white/20">
                    <div class="flex items-center gap-3">
                        <x-site.logo :product="$key" class="size-10" />
                        <h2 class="text-lg font-semibold text-zinc-950 dark:text-white">
                            <a href="{{ \App\Support\Products::url($key) }}" class="after:absolute after:inset-0">{{ $package['name'] }}</a>
                        </h2>
                    </div>

                    @if ($package['description'] ?? null)
                        <p class="text-sm/6">{{ $package['description'] }}</p>
                    @endif

                    <code class="justify-self-start rounded-md bg-zinc-950/5 px-2 py-1 font-mono text-xs dark:bg-white/10">composer require {{ $package['repository'] }}</code>
                </li>
            @endforeach
        </ul>
    </div>
</x-site.shell>
