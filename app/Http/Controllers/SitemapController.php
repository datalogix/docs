<?php

namespace App\Http\Controllers;

use App\Support\ProductDocs;
use App\Support\Products;
use Illuminate\Http\Response;

/**
 * The sitemap of a package: every page of its site, its plugins' included, on its public domain.
 */
class SitemapController extends Controller
{
    public function __invoke(string $product): Response
    {
        $urls = collect([$product, ...Products::plugins($product)->keys()])
            ->flatMap(fn (string $key) => ProductDocs::paths($key))
            ->map(fn (string $path) => '<url><loc>'.e(Products::publicUrl($product).$path).'</loc></url>')
            ->implode("\n");

        return response(<<<XML
            <?xml version="1.0" encoding="UTF-8"?>
            <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
            {$urls}
            </urlset>
            XML, headers: ['Content-Type' => 'application/xml']);
    }
}
