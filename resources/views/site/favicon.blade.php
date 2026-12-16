{{--
    The favicon of a package without one of its own (Site::favicon()): its `icon` on the dark square of its
    logo (components/site/logo), the same colors.
--}}
@php
    preg_match('/<svg[^>]*viewBox="([^"]+)"[^>]*>(.*)<\/svg>/s', (string) \TALLKit\Facades\TALLKit::iconSvg($icon), $svg);
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
    <defs>
        <linearGradient id="square" x1="0" y1="0" x2="32" y2="32" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#18181b"/>
            <stop offset="1" stop-color="#3f3f46"/>
        </linearGradient>
    </defs>
    <rect width="32" height="32" rx="8" fill="url(#square)"/>
    @if ($svg)
        <svg x="6.4" y="6.4" width="19.2" height="19.2" viewBox="{{ $svg[1] }}" color="#38bdf8">{!! $svg[2] !!}</svg>
    @endif
</svg>
