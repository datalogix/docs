{{--
    The TALLKit mark: a geometric "tk", the tag prefix of every component. Same drawing as public/favicon.svg.
    Another package (`product`, a key of config/products.php) shows its icon on the same dark square,
    and the page listing them all (no package) a box of packages.
--}}
@props(['product' => null])

@if (! (\App\Support\Products::get((string) $product)['showcase'] ?? false))
    <span {{ $attributes->class('grid place-items-center rounded-lg bg-linear-to-br from-zinc-900 to-zinc-700 text-sky-400') }} aria-hidden="true">
        <tk:icon :name="\App\Support\Products::get((string) $product)['icon'] ?? 'mdi:package-variant-closed'" class="size-3/5" />
    </span>
@else
    @php($gradient = 'tk-logo-'.Str::lower(Str::random(6)))
    <svg {{ $attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true']) }} xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="{{ $gradient }}" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#18181b" />
                <stop offset="1" stop-color="#3f3f46" />
            </linearGradient>
        </defs>
        <rect width="32" height="32" rx="8" fill="url(#{{ $gradient }})" />
        <path d="M11 7.5v11.5a3.5 3.5 0 0 0 3.5 3.5M7.5 12.5h7" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M19 7.5v17M25 12.5l-6 5.5 6.5 6.5" fill="none" stroke="#38bdf8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
@endif
