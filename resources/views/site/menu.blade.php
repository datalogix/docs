{{--
    The links of the docs menu, kept as HTML by App\Support\SiteMenu, which marks the current page afterwards:
    nothing here may depend on the page. Plain links with the site's own classes (.site-nav-* in app.css):
    there are over a hundred, and a tk:nav.item each would make the menu most of the page.
--}}
<nav id="docs-nav" aria-label="Docs" class="site-nav px-4 py-6 lg:px-0 lg:pe-2 lg:py-8">
    @foreach ($menu as $group => $pages)
        <div class="mb-6">
            <p class="site-nav-heading">{{ $group }}</p>

            @foreach ($pages as $page)
                <a href="{{ $page['href'] }}" wire:navigate.hover class="site-nav-link">{{ $page['label'] }}</a>
            @endforeach
        </div>
    @endforeach
</nav>
