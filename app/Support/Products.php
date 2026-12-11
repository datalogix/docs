<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * The packages this app documents (config/products.php), each on its own domains: TALLKit, with its
 * showcase, and the others, whose guides are their docs/ folder.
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
     * The products documented only by their docs/ folder (not the showcase).
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function documented(): Collection
    {
        return static::all()->reject(fn (array $product) => $product['showcase'] ?? false);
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
     * The product whose GitHub repository this is, if any.
     */
    public static function forRepository(string $repository): ?string
    {
        return static::all()->search(fn (array $product) => strcasecmp($product['repository'] ?? '', $repository) === 0) ?: null;
    }
}
