<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * The packages this app documents (config/products.php), each on its own domains and with its
 * own site (Site).
 */
class Products
{
    /**
     * @return array<string, mixed>|null
     */
    public static function get(string $key): ?array
    {
        $product = config('products.'.$key);

        return is_array($product) ? ['key' => $key, ...$product] : null;
    }

    /**
     * Every product, in the order of the config.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function all(): Collection
    {
        return collect(config('products', []))->map(fn (array $product, string $key) => static::get($key));
    }

    /**
     * The product of the request's host, or null on the page that lists them all.
     */
    public static function current(): ?string
    {
        $host = Str::lower(request()->getHost());

        return static::all()->search(fn (array $product) => in_array($host, array_map(Str::lower(...), $product['domains'] ?? []), true)) ?: null;
    }

    /**
     * The address of a product: the domain of the same kind as the request's (a `.test` page links to the
     * `.test` domain), its public one otherwise, with the request's scheme and port on a local one.
     */
    public static function url(string $key): ?string
    {
        $domains = static::get($key)['domains'] ?? [];

        if ($domains === []) {
            return null;
        }

        $request = request();
        $suffix = Str::afterLast($request->getHost(), '.');
        $local = collect($domains)->first(fn (string $domain) => in_array($suffix, ['test', 'localhost'], true) && Str::afterLast($domain, '.') === $suffix);

        return $local
            ? $request->getScheme().'://'.$local.(in_array($request->getPort(), [80, 443], true) ? '' : ':'.$request->getPort())
            : 'https://'.$domains[0];
    }

    /**
     * How a product's site is put together, null for no product.
     */
    public static function site(?string $key): ?Site
    {
        $product = static::get((string) $key);

        return $product === null ? null : new ($product['site'] ?? Site::class)($key, $product);
    }

    /**
     * The public address of a product, whatever host the request is on: what search engines should keep.
     */
    public static function publicUrl(string $key): ?string
    {
        $domain = static::get($key)['domains'][0] ?? null;

        return $domain === null ? null : 'https://'.$domain;
    }

    /**
     * The product whose GitHub repository this is, if any.
     */
    public static function forRepository(string $repository): ?string
    {
        return static::all()->search(fn (array $product) => strcasecmp($product['repository'] ?? '', $repository) === 0) ?: null;
    }
}
