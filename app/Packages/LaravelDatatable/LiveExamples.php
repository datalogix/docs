<?php

namespace App\Packages\LaravelDatatable;

use App\Support\ExampleCode;
use App\Support\LiveComponents;
use App\Support\LiveExamples as Contract;

/**
 * Runs a ```php live block of Laravel Datatable's docs: the block is the methods of a Livewire
 * component (a `table(): DataTableBuilder` and the ones its actions call) under its `use` lines.
 * Each block becomes a component (LiveComponents) on the sample posts (`App\Models\Post` in the
 * docs), its table's state kept out of the URL, so the examples of one page don't share it.
 */
class LiveExamples implements Contract
{
    public const PACKAGE = 'laravel-datatable';

    /**
     * What the docs import, and what the site gives them instead.
     */
    protected const ALIASES = [
        'App\\Models\\Post' => Models\Post::class,
    ];

    /**
     * The table's query string, kept out of the page's URL.
     */
    protected const QUERY_STRINGS = [
        'queryStringInteractsWithDataTablePagination',
        'queryStringInteractsWithDataTableSort',
        'queryStringInteractsWithDataTableSearch',
        'queryStringInteractsWithDataTableFilters',
    ];

    public static function available(): bool
    {
        return class_exists('Datalogix\\DataTable\\DataTableBuilder');
    }

    public function component(string $code): ?string
    {
        if (! static::available()) {
            return null;
        }

        [$imports, $body, $view] = static::parts($code);

        return LiveComponents::make(self::PACKAGE, $body, $view, $imports, ['InteractsWithDataTable']);
    }

    public function code(string $code): string
    {
        [$uses, $body] = LiveComponents::splitImports($code);
        $imports = collect(['Datalogix\\DataTable\\DataTableBuilder', 'Datalogix\\DataTable\\Livewire\\Concerns\\InteractsWithDataTable', ...$uses])
            ->unique()
            ->map(fn (string $use) => 'use '.$use.';')
            ->implode("\n");

        return ExampleCode::livewire($imports."\n\nuse InteractsWithDataTable;\n\n".$body, static::table($body));
    }

    public static function registerAll(): void
    {
        if (static::available()) {
            LiveComponents::registerAll(self::PACKAGE);
        }
    }

    /**
     * What a block becomes: its `use` lines (the sample posts in place of App\Models\Post, plus the
     * builder and the trait), its methods with the query strings turned off, and a view rendering
     * the table of its first method returning a builder.
     *
     * @return array{0: array<int, string>, 1: string, 2: string}
     */
    public static function parts(string $code): array
    {
        [$uses, $body] = LiveComponents::splitImports($code);

        $imports = collect($uses)
            ->map(function (string $use) {
                [$class, $alias] = array_pad(preg_split('/\s+as\s+/', $use), 2, null);
                $alias ??= class_basename($class);
                $class = self::ALIASES[$class] ?? $class;

                return $class.($alias !== class_basename($class) ? ' as '.$alias : '');
            })
            ->prepend('Datalogix\\DataTable\\Livewire\\Concerns\\InteractsWithDataTable')
            ->prepend('Datalogix\\DataTable\\DataTableBuilder')
            ->unique()
            ->values()
            ->all();

        $queryStrings = collect(self::QUERY_STRINGS)
            ->map(fn (string $name) => "protected function {$name}(): array\n{\n    return [];\n}")
            ->implode("\n\n");

        return [$imports, $body."\n\n".$queryStrings, '<div>'.static::table($body).'</div>'];
    }

    /**
     * The table of the block's first method returning a builder.
     */
    protected static function table(string $body): string
    {
        $method = preg_match('/public function (\w+)\(\)\s*:\s*DataTableBuilder/', $body, $match) ? $match[1] : 'table';

        return '<x-datatable :builder="$this->'.$method.'()" />';
    }
}
