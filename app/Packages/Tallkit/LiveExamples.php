<?php

namespace App\Packages\Tallkit;

use App\Support\LiveComponents;
use App\Support\ShowsExampleState;
use Throwable;

use function Livewire\on;

/**
 * Runs a doc example whose state is a ```php live block (see ComponentDocs::examples): the block
 * is the body of a Livewire component (its properties and methods, under its `use` lines) and the
 * example's Blade its view, with its public properties shown under it (ShowsExampleState), so an
 * action that only changes the state shows what it did.
 */
class LiveExamples
{
    public const PACKAGE = 'tallkit';

    /**
     * The name of the component running the example, or null to show its code only.
     *
     * @param  array{blade: string, php: ?string, component: bool}  $example
     */
    public static function component(array $example): ?string
    {
        if (! $example['component']) {
            return null;
        }

        try {
            [$imports, $body] = LiveComponents::splitImports((string) $example['php']);

            // A paginated example keeps its page to itself: it doesn't write `?page=2` to the docs' URL.
            if (preg_match('/^\s*use\s+[^;]*\bWithPagination\b/m', $body)) {
                $body = "use \\Livewire\\WithoutUrlPagination;\n\n".$body;
            }

            return LiveComponents::make(self::PACKAGE, $body, static::view($example['blade']), [...$imports, ShowsExampleState::class], ['ShowsExampleState']);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    public static function registerAll(): void
    {
        LiveComponents::registerAll(self::PACKAGE);

        // A layout's x-persist key is the same in every example: scoped by the example's component,
        // as page.blade.php does for the others, so wire:navigate doesn't mix two examples' sidebars.
        on('render', function ($component) {
            if (! str_starts_with($component::class, LiveComponents::namespace(self::PACKAGE).'\\')) {
                return null;
            }

            return fn (string $html) => preg_replace('/\bx-persist="([^"]*)"/', 'x-persist="'.$component->getName().'-$1"', $html);
        });
    }

    /**
     * The example's Blade in one root (`contents`: its elements stay items of the preview), then its state.
     */
    protected static function view(string $blade): string
    {
        return "<div class=\"contents\">\n{$blade}\n<x-site.state :state=\"\$this->exampleState()\" />\n</div>";
    }
}
