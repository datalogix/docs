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
     * The products listed as packages: every one but the plugins, which are listed under their parent.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function packages(): Collection
    {
        return static::all()->reject(fn (array $product) => isset($product['parent']));
    }

    /**
     * The plugins of a product, in the order of the config.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function plugins(string $key): Collection
    {
        return collect(static::get($key)['plugins'] ?? [])->mapWithKeys(fn (string $plugin) => [$plugin => static::get($plugin)])->filter();
    }

    /**
     * Where a plugin is on its parent's site (`/plugin/account` for laravel-guardian-account), empty for a
     * package.
     */
    public static function path(string $key): string
    {
        $parent = static::get($key)['parent'] ?? null;

        return $parent === null ? '' : '/plugin/'.Str::after($key, $parent.'-');
    }

    /**
     * The product of the page: the package of the request's host or, on a host no package claims, of its
     * path (`/tallkit/docs/installation`), or the plugin of that package the page is under
     * (`/plugin/account`). Null on the page that lists them all.
     */
    public static function current(): ?string
    {
        $request = request();
        $package = static::ofHost();
        $offset = 1;

        if ($package === null) {
            $package = (string) $request->segment(1);
            $offset = 2;

            if (! static::packages()->has($package)) {
                return null;
            }
        }

        $path = '/'.$request->segment($offset).'/'.$request->segment($offset + 1);

        return static::plugins($package)->keys()->first(fn (string $plugin) => static::path($plugin) === $path) ?? $package;
    }

    /**
     * The package claiming a host (the request's by default), null when none does. Its plugins are on its
     * domains too, under their path.
     */
    public static function ofHost(?string $host = null): ?string
    {
        $host = Str::lower($host ?? request()->getHost());

        return static::packages()->search(fn (array $product) => in_array($host, array_map(Str::lower(...), $product['domains'] ?? []), true)) ?: null;
    }

    /**
     * The page that lists every product, seen from a page of one: the root of a host no product claims, else
     * the app's own address (APP_URL). Null when that is a product's domain, which has no list.
     */
    public static function listUrl(): ?string
    {
        if (static::ofHost() === null) {
            return '/';
        }

        $url = (string) config('app.url');
        $host = parse_url($url, PHP_URL_HOST);

        return $host && static::ofHost($host) === null ? $url : null;
    }

    /**
     * What the paths of a product start with: nothing on its own domain, `/<product>` on a host no product
     * claims, where they all live side by side. A plugin's add its path to its parent's.
     */
    public static function base(string $key): string
    {
        return (static::ofHost() === null ? '/'.(static::get($key)['parent'] ?? $key) : '').static::path($key);
    }

    /**
     * The address of a product, seen from the request's host: its path on a host no product claims, else
     * its domain.
     */
    public static function url(string $key): ?string
    {
        $origin = static::origin($key);

        return $origin === null ? null : $origin.static::base($key);
    }

    /**
     * What comes before the paths of a product (its Site's links, which have their base): nothing on a host
     * no product claims, else its domain (domain()).
     */
    public static function origin(string $key): ?string
    {
        $domain = static::domain($key);

        return $domain !== null && static::ofHost() === null ? '' : $domain;
    }

    /**
     * The address of a product on its domain, whatever host the request is on: a plugin's under its parent's
     * (`https://laravel-guardian.datalogix.com.br/plugin/account`).
     */
    public static function domainUrl(string $key): ?string
    {
        $domain = static::domain($key);

        return $domain === null ? null : $domain.static::path($key);
    }

    /**
     * The domain of a product of the same kind as the request's (a `.test` or `.localhost` page links to
     * that kind of domain), its public one otherwise, with the request's scheme and port on a local one.
     */
    protected static function domain(string $key): ?string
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

        return $domain === null ? null : 'https://'.$domain.static::path($key);
    }

    /**
     * The product whose GitHub repository this is, if any.
     */
    public static function forRepository(string $repository): ?string
    {
        return static::all()->search(fn (array $product) => strcasecmp($product['repository'] ?? '', $repository) === 0) ?: null;
    }
}
