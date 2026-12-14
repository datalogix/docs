@php
    $site = \App\Support\Products::site('tallkit');
    $count = \App\Packages\Tallkit\Showcase::components()->count();
    $categories = \App\Packages\Tallkit\Showcase::components()->groupBy('category');
    $features = [
        ['mdi:lightning-bolt-outline', 'Livewire ready', '`wire:model`, loading states, uploads, toasts and modals opened from your component, with no glue code.'],
        ['mdi:language-html5', 'Works without Livewire', 'Plain Blade and Alpine.js: every component renders in a regular Laravel view too.'],
        ['mdi:theme-light-dark', 'Dark mode', 'Every component has a dark style, and the appearance toggle remembers the choice.'],
        ['mdi:human', 'Accessible', 'Roles, labels, focus management and keyboard support following the WAI-ARIA patterns.'],
        ['mdi:format-textdirection-r-to-l', 'RTL and translations', 'Right-to-left layouts and translated labels, messages and dates out of the box.'],
        ['mdi:tune-variant', 'Customizable', 'Classes go where you expect, and prefixed attributes (`icon:class`, `label:class`) reach the inner parts.'],
    ];
    $snippet = <<<'BLADE'
        <tk:input name="company" icon="mdi:office-building-outline" help="As it appears on invoices." />

        <tk:input wire:model="website" prefix="https://" clearable />
        BLADE;
@endphp

<x-site.shell>
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 h-[36rem] bg-[radial-gradient(60%_50%_at_50%_0%,--theme(--color-sky-200/60%),transparent)] dark:bg-[radial-gradient(60%_50%_at_50%_0%,--theme(--color-sky-500/15%),transparent)]"></div>

        <div class="mx-auto grid max-w-5xl justify-items-center gap-8 px-4 pt-20 pb-16 text-center sm:px-6 sm:pt-28 lg:px-8">
            <a href="{{ $site->href('/components') }}" wire:navigate.hover class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-sm text-zinc-600 ring-1 ring-zinc-950/10 transition hover:ring-zinc-950/20 dark:bg-white/5 dark:text-zinc-300 dark:ring-white/10">
                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                {{ $count }} components for Laravel 12 and 13, Livewire 4 and Tailwind 4
                <tk:icon name="mdi:arrow-right" class="size-4" />
            </a>

            <h1 class="max-w-4xl text-5xl font-semibold tracking-tight text-balance text-zinc-950 sm:text-6xl dark:text-white">
                Blade components for the <span class="bg-gradient-to-r from-sky-500 to-indigo-500 bg-clip-text text-transparent">TALL stack</span>
            </h1>

            <p class="max-w-2xl text-lg leading-8 text-pretty text-zinc-600 dark:text-zinc-400">
                Forms, layouts, navigation, data display, charts and editors. Write <code class="whitespace-nowrap rounded bg-zinc-100 px-1.5 py-0.5 font-mono text-base text-zinc-800 dark:bg-white/10 dark:text-zinc-200">&lt;tk:input name="email" /&gt;</code> and get the label, the validation error, dark mode and accessibility for free.
            </p>

            <div class="flex flex-wrap justify-center gap-3">
                <tk:button :href="$site->href('/docs/introduction')" variant="inverse" size="lg" icon-trailing="mdi:arrow-right">Get started</tk:button>
                <tk:button :href="$site->href('/components')" variant="outline" size="lg">Browse components</tk:button>
            </div>

            <div class="flex items-center gap-3 rounded-xl bg-white py-2 ps-4 pe-2 font-mono text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-950/10 dark:bg-zinc-900 dark:text-zinc-300 dark:shadow-lg dark:ring-white/10">
                <span class="select-none text-zinc-400 dark:text-zinc-500">$</span>
                <span id="install-command">composer require datalogix/tallkit</span>
                <tk:copyable target="install-command" size="sm" class="text-zinc-400 hover:text-zinc-950 dark:hover:text-white" aria-label="Copy the install command" />
            </div>
        </div>
    </section>

    {{-- Live showcase --}}
    <section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8">
        <div class="grid gap-4 rounded-3xl bg-zinc-50 p-4 ring-1 ring-zinc-950/5 sm:p-6 lg:grid-cols-3 dark:bg-white/[0.03] dark:ring-white/10">
            <div class="grid content-start gap-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-zinc-950/5 dark:bg-zinc-900 dark:ring-white/10">
                <div class="grid gap-1">
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Welcome back</h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Sign in to your workspace.</p>
                </div>
                <tk:input name="email" type="email" label="Email" placeholder="you@company.com" icon="mdi:email-outline" />
                <tk:password name="password" label="Password" />
                <div class="flex items-center justify-between">
                    <tk:checkbox name="remember" label="Remember me" />
                    <tk:link href="#" class="text-sm">Forgot password?</tk:link>
                </div>
                <tk:button variant="primary" class="w-full">Sign in</tk:button>
            </div>

            <div class="grid content-start gap-4 lg:col-span-2">
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ([['Revenue', '$48,290', '+12.5%', 72, 'green'], ['Orders', '1,284', '+4.1%', 54, 'blue'], ['Refunds', '23', '-2.3%', 18, 'red']] as [$label, $value, $delta, $progress, $color])
                        <div class="grid gap-3 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-950/5 dark:bg-zinc-900 dark:ring-white/10">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</span>
                                <tk:badge :color="$color" size="xs" rounded>{{ $delta }}</tk:badge>
                            </div>
                            <span class="text-2xl font-semibold tracking-tight text-zinc-950 dark:text-white">{{ $value }}</span>
                            <tk:progress :value="$progress" :color="$color" size="xs" />
                        </div>
                    @endforeach
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid content-start gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-950/5 dark:bg-zinc-900 dark:ring-white/10">
                        <h2 class="font-semibold text-zinc-950 dark:text-white">Notifications</h2>
                        <tk:switch name="weekly" label="Weekly summary" description="A digest every Monday." checked />
                        <tk:switch name="mentions" label="Mentions" description="When someone mentions you." />
                        <tk:select name="frequency" label="Frequency" value="daily" :options="['instant' => 'Instantly', 'hourly' => 'Hourly', 'daily' => 'Daily']" />
                    </div>

                    <div class="grid content-start gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-950/5 dark:bg-zinc-900 dark:ring-white/10">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold text-zinc-950 dark:text-white">Team</h2>
                            <tk:button.menu size="sm" variant="ghost" :items="[['label' => 'Invite member', 'icon' => 'mdi:account-plus-outline'], ['label' => 'Manage roles', 'icon' => 'mdi:shield-account-outline'], null, ['label' => 'Leave team', 'icon' => 'mdi:logout', 'variant' => 'danger']]" />
                        </div>

                        @foreach ([['Ada Lovelace', 'Owner', 'green'], ['Alan Turing', 'Admin', 'blue'], ['Grace Hopper', 'Member', 'zinc']] as [$name, $role, $color])
                            <div class="flex items-center gap-3">
                                <tk:avatar :$name color="auto" size="sm" />
                                <span class="text-sm font-medium text-zinc-950 dark:text-white">{{ $name }}</span>
                                <tk:badge :$color size="xs" class="ms-auto">{{ $role }}</tk:badge>
                            </div>
                        @endforeach

                        <tk:button size="sm" variant="outline" icon="mdi:bell-ring-outline" x-on:click="$tallkit.toast().success('Invitation sent to the team.')">Send a toast</tk:button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="border-y border-zinc-950/5 bg-zinc-50/60 dark:border-white/10 dark:bg-white/[0.02]">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-24 sm:px-6 lg:px-8">
            <div class="grid max-w-2xl gap-3">
                <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">Everything a Laravel app needs, already wired</h2>
                <p class="text-lg text-zinc-600 dark:text-zinc-400">Components that know about Laravel: validation errors, old input, translations, routes and Livewire.</p>
            </div>

            <div class="grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as [$icon, $title, $text])
                    <div class="grid content-start gap-3">
                        <span class="grid size-10 place-items-center rounded-lg bg-white text-sky-600 shadow-sm ring-1 ring-zinc-950/5 dark:bg-white/5 dark:text-sky-400 dark:ring-white/10">
                            <tk:icon :name="$icon" class="size-5" />
                        </span>
                        <h3 class="font-semibold text-zinc-950 dark:text-white">{{ $title }}</h3>
                        <p class="site-inline text-sm leading-6">{!! \App\Packages\Tallkit\ComponentDocs::inline($text) !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Less markup --}}
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-24 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div class="grid gap-4">
            <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">One tag, the whole field</h2>
            <p class="text-lg text-zinc-600 dark:text-zinc-400">
                The label comes from the name, the error from the validation bag and the value from <code class="font-mono text-base">wire:model</code>. Icons, help text, a clear button or a copy button are one attribute away.
            </p>
            <div>
                <tk:button :href="$site->href('/components/input')" variant="ghost" icon-trailing="mdi:arrow-right" class="-ms-3">See the input docs</tk:button>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl ring-1 ring-zinc-950/10 dark:ring-white/10">
            <div class="grid gap-4 bg-white p-6 dark:bg-zinc-900">
                <tk:input name="company" label="Company" icon="mdi:office-building-outline" help="As it appears on invoices." />
                <tk:input name="website" label="Website" prefix="https://" placeholder="acme.com" clearable />
            </div>
                <tk:code :code="$snippet" language="html" copyable class="rounded-none ring-0 border-t border-zinc-950/10 dark:border-white/10" />
        </div>
    </section>

    {{-- Categories --}}
    <section class="mx-auto grid max-w-6xl gap-10 px-4 pb-24 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="grid gap-3">
                <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 dark:text-white">Browse by category</h2>
                <p class="text-lg text-zinc-600 dark:text-zinc-400">From a badge to a full calendar.</p>
            </div>
            <tk:button :href="$site->href('/components')" variant="outline" icon-trailing="mdi:arrow-right">All components</tk:button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (\App\Packages\Tallkit\Showcase::categories() as $category)
                @php($pages = $categories->get($category, collect()))
                @continue($pages->isEmpty())
                <div class="grid content-start gap-3 rounded-2xl p-5 ring-1 ring-zinc-950/10 dark:ring-white/10">
                    <div class="flex items-baseline justify-between">
                        <h3 class="font-semibold text-zinc-950 dark:text-white">{{ $category }}</h3>
                        <span class="text-sm text-zinc-400">{{ $pages->count() }}</span>
                    </div>
                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-sm">
                        @foreach ($pages->take(8) as $page)
                            <a href="{{ $page['href'] }}" wire:navigate.hover class="text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">{{ $page['label'] }}</a>
                        @endforeach
                        @if ($pages->count() > 8)
                            <span class="text-zinc-400">+{{ $pages->count() - 8 }} more</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Call to action --}}
    <section class="px-4 pb-24 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl justify-items-center gap-6 rounded-3xl bg-gradient-to-b from-zinc-50 to-sky-50/70 px-6 py-16 text-center ring-1 ring-zinc-950/5 dark:from-white/[0.04] dark:to-white/[0.02] dark:ring-white/10">
            <h2 class="text-3xl font-semibold tracking-tight text-zinc-950 sm:text-4xl dark:text-white">Ready to build?</h2>
            <p class="max-w-xl text-lg text-zinc-600 dark:text-zinc-400">Install the package, import the stylesheet and start writing <code class="font-mono text-base text-zinc-800 dark:text-zinc-200">&lt;tk:...&gt;</code> tags.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <tk:button :href="$site->href('/docs/installation')" variant="inverse" size="lg">Installation guide</tk:button>
                <tk:button href="https://github.com/datalogix/tallkit" external variant="outline" size="lg" icon="mdi:github">Star on GitHub</tk:button>
            </div>
        </div>
    </section>
</x-site.shell>
