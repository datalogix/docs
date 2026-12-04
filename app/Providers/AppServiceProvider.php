<?php

namespace App\Providers;

use App\Support\BladeFormatter;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The docs site is in English, whatever APP_LOCALE says, so labels and messages match the docs.
        app()->setLocale('en');

        Blade::prepareStringsForCompilationUsing($this->captureExampleSource(...));
    }

    /**
     * Gives each <x-showcase.example> the Blade source written inside it (base64, in `source`),
     * so the page shows the exact code of the example it renders. What sits between
     * `{{-- demo --}}` and `{{-- /demo --}}` renders but stays out of the code (a value shown live, a reset button).
     * A tag with more than one attribute is shown with one attribute per line (BladeFormatter).
     */
    protected function captureExampleSource(string $template): string
    {
        $attributes = '((?:[^>"\']|"[^"]*"|\'[^\']*\')*)';

        return preg_replace_callback(
            '/<x-showcase\.example\b'.$attributes.'>(.*?)<\/x-showcase\.example>/s',
            fn (array $match) => '<x-showcase.example source="'.base64_encode(BladeFormatter::attributesPerLine($this->dedent($this->withoutDemo($match[2])))).'"'.$match[1].'>'
                .$match[2].'</x-showcase.example>',
            $template,
        );
    }

    protected function withoutDemo(string $code): string
    {
        // TALLKit's hooks run first: each <tk:preview> gets a `source`, not part of the code, and tk: tags become x-tallkit::.
        $code = preg_replace('/(<x-tallkit::preview\b[^>]*?) source="[A-Za-z0-9+\/=]*"/', '$1', $code);
        $code = preg_replace('/<(\/?)x-tallkit::/', '<$1tk:', $code);

        $code = preg_replace('/^[ \t]*\{\{--\s*demo\s*--\}\}.*?\{\{--\s*\/demo\s*--\}\}[ \t]*(\n|$)/ms', '', $code);
        $code = preg_replace('/\{\{--\s*demo\s*--\}\}.*?\{\{--\s*\/demo\s*--\}\}/s', '', $code);

        return preg_replace('/\n{3,}/', "\n\n", $code);
    }

    protected function dedent(string $code): string
    {
        $lines = explode("\n", trim($code, "\n"));

        $indent = collect($lines)
            ->filter(fn (string $line) => trim($line) !== '')
            ->map(fn (string $line) => strlen($line) - strlen(ltrim($line)))
            ->min() ?? 0;

        return rtrim(implode("\n", array_map(fn (string $line) => substr($line, $indent), $lines)));
    }
}
