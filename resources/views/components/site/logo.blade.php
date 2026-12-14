{{--
    The mark of a package (`product`, a key of config/products.php): its own logo (Site::logo()), or its
    icon on a dark square. The page listing them all (no package) shows a box.
--}}
@props(['product' => null])

@php($logo = \App\Support\Products::site($product)?->logo())

@if ($logo)
    <x-dynamic-component :component="$logo" :attributes="$attributes" />
@else
    <span {{ $attributes->class('grid place-items-center rounded-lg bg-linear-to-br from-zinc-900 to-zinc-700 text-sky-400') }} aria-hidden="true">
        <tk:icon :name="\App\Support\Products::get((string) $product)['icon'] ?? 'mdi:package-variant-closed'" class="size-3/5" />
    </span>
@endif
