<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Livewire\Livewire;

/**
 * Livewire components made from the code of a package's docs (its live examples): each one a class
 * of its own, written once in storage/framework/live-examples/<package> (named by a hash of what it
 * is made of) and registered as `<package>-example<hash>`. The code comes from the package's own
 * repository: whoever can change those docs can run code here.
 */
class LiveComponents
{
    /**
     * The name of the component made of this class body and view, written the first time.
     *
     * @param  array<int, string>  $imports  `use` lines, without `use` and `;` (`Foo\Bar`, `Foo\Bar as Baz`)
     * @param  array<int, string>  $traits
     */
    public static function make(string $package, string $body, string $view, array $imports = [], array $traits = []): string
    {
        $class = 'Example'.substr(md5(serialize([$body, $view, $imports, $traits])), 0, 16);
        $file = static::folder($package).'/'.$class.'.php';

        if (! File::exists($file)) {
            File::ensureDirectoryExists(static::folder($package));
            File::put($file, static::source($package, $class, $body, $view, $imports, $traits));
        }

        return static::register($package, $file);
    }

    /**
     * Registers the components written so far, so a Livewire update finds the one it renders.
     */
    public static function registerAll(string $package): void
    {
        foreach (File::glob(static::folder($package).'/Example*.php') as $file) {
            static::register($package, $file);
        }
    }

    /**
     * Loads a component's class when Livewire first needs it, so a file that doesn't compile breaks
     * only its own example, not every request of the site.
     */
    protected static function autoload(string $package): void
    {
        static $packages = [];

        if (isset($packages[$package])) {
            return;
        }

        $packages[$package] = true;
        $prefix = static::namespace($package).'\\';

        spl_autoload_register(function (string $class) use ($package, $prefix) {
            if (str_starts_with($class, $prefix) && is_file($file = static::folder($package).'/'.substr($class, strlen($prefix)).'.php')) {
                require_once $file;
            }
        });
    }

    public static function folder(string $package): string
    {
        return storage_path('framework/live-examples/'.$package);
    }

    public static function namespace(string $package): string
    {
        return 'App\\LiveExamples\\'.str_replace(' ', '', ucwords(str_replace('-', ' ', $package)));
    }

    /**
     * The `use` lines of a block of PHP, and the block without them. Only a qualified name
     * (`use Livewire\WithPagination;`) is an import: a bare one (`use WithPagination;`) uses a trait.
     *
     * @return array{0: array<int, string>, 1: string}
     */
    public static function splitImports(string $code): array
    {
        $import = '/^use\s+((?:function\s+|const\s+)?\\\\?\w+\\\\[^;]+?)\s*;[ \t]*$\n?/m';
        preg_match_all($import, $code, $uses);

        return [$uses[1], trim(preg_replace($import, '', $code))];
    }

    protected static function register(string $package, string $file): string
    {
        static::autoload($package);

        $class = basename($file, '.php');
        $name = $package.'-'.strtolower($class);
        Livewire::component($name, static::namespace($package).'\\'.$class);

        return $name;
    }

    /**
     * @param  array<int, string>  $imports
     * @param  array<int, string>  $traits
     */
    protected static function source(string $package, string $class, string $body, string $view, array $imports, array $traits): string
    {
        $imports = collect(['Livewire\\Component', ...$imports])
            ->unique()
            ->map(fn (string $import) => "use {$import};")
            ->implode("\n");
        $traits = $traits ? '    use '.implode(', ', $traits).";\n\n" : '';
        $body = preg_replace('/^(?=.)/m', '    ', trim($body));
        $namespace = static::namespace($package);
        $view = var_export($view, true);

        return <<<PHP
            <?php

            namespace {$namespace};

            {$imports}

            // Written by App\\Support\\LiveComponents from a live example of the docs of {$package}.
            class {$class} extends Component
            {
            {$traits}{$body}

                public function render(): string
                {
                    return {$view};
                }
            }

            PHP;
    }
}
