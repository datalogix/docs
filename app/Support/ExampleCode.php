<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * The code shown under an example: the Blade alone, or, when the example uses Livewire state,
 * the whole Livewire 4 single-file component (the class in a `<?php` block, then the markup).
 */
class ExampleCode
{
    /**
     * Imports added when the class code uses the name (as `Name::`, `new Name`, `#[Name]`, a type or a trait).
     */
    protected const IMPORTS = [
        'Computed' => 'Livewire\Attributes\Computed',
        'On' => 'Livewire\Attributes\On',
        'Validate' => 'Livewire\Attributes\Validate',
        'Url' => 'Livewire\Attributes\Url',
        'WithPagination' => 'Livewire\WithPagination',
        'WithFileUploads' => 'Livewire\WithFileUploads',
        'DateRange' => 'TALLKit\Livewire\DateRange',
        'User' => 'App\Models\User',
    ];

    /**
     * Traits a component uses, written as `use Name;` in the class.
     */
    protected const TRAITS = ['WithPagination', 'WithFileUploads'];

    /**
     * The single-file component: imports, the class with the example's properties and methods,
     * and the Blade inside one root element, as Livewire requires.
     */
    public static function livewire(string $php, string $blade): string
    {
        $imports = ['Livewire\Component'];
        $traits = [];
        $body = [];
        $heredoc = null;

        foreach (explode("\n", str_replace("\r\n", "\n", trim($php))) as $line) {
            // Lines inside a heredoc or nowdoc are its text, even one that reads `use ...;`.
            if ($heredoc !== null) {
                $body[] = $line;
                $heredoc = preg_match('/^\s*'.preg_quote($heredoc, '/').'\b/', $line) ? null : $heredoc;

                continue;
            }

            if (preg_match('/<<<\s*([\'"]?)(\w+)\1\s*$/', $line, $match)) {
                $heredoc = $match[2];
            }

            if (preg_match('/^use ([\w\\\\]+);$/', trim($line), $match)) {
                $name = Str::afterLast($match[1], '\\');

                // A full name is an import; a short one, or a known trait, is used in the class.
                if (str_contains($match[1], '\\')) {
                    $imports[] = $match[1];
                }

                if (in_array($name, self::TRAITS, true) || ! str_contains($match[1], '\\')) {
                    $traits[] = $name;
                }

                continue;
            }

            $body[] = $line;
        }

        $body = trim(implode("\n", $body), "\n");

        foreach (self::IMPORTS as $name => $class) {
            if (in_array($name, $traits, true) || preg_match('/(#\['.$name.'\b|\b'.$name.'::|new '.$name.'\b|\??\b'.$name.' \$)/', $body)) {
                $imports[] = $class;
            }
        }

        $imports = collect($imports)->unique()->sort()->map(fn (string $class) => 'use '.$class.';')->implode("\n");
        $class = collect([
            $traits ? collect($traits)->unique()->map(fn (string $trait) => 'use '.$trait.';')->implode("\n") : null,
            $body,
        ])->filter()->implode("\n\n");

        return "<?php\n\n".$imports."\n\nnew class extends Component {\n".static::indent($class)."\n};\n?>\n\n<div>\n".static::indent($blade)."\n</div>";
    }

    protected static function indent(string $code): string
    {
        return collect(explode("\n", $code))
            ->map(fn (string $line) => $line === '' ? '' : '    '.$line)
            ->implode("\n");
    }
}
