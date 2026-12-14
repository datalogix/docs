<?php

namespace App\Support;

/**
 * The docs menu of a package as HTML (site/menu.blade.php). Every page shows the same one and a package may
 * list over a hundred pages, so it is rendered once and kept until the menu, its view or TALLKit changes.
 */
class SiteMenu
{
    public static function html(string $product): string
    {
        $menu = Products::site($product)->menu();

        $html = Markdown::remember(
            'site-menu:'.Products::base($product).$product,
            md5(json_encode($menu)).':'.filemtime(resource_path('views/site/menu.blade.php')).':'.Markdown::version(),
            fn () => view('site.menu', ['menu' => $menu])->render(),
        );

        return static::markCurrent($html, '/'.request()->path());
    }

    /**
     * Marks the link of the current page as tk:nav.item does.
     */
    protected static function markCurrent(string $html, string $path): string
    {
        $href = 'href="'.e($path).'"';

        return str_replace($href, 'data-current="data-current" aria-current="page" '.$href, $html);
    }
}
