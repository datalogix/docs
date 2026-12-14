<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\InlinesOnly\InlinesOnlyExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Turns the Markdown of the docs into the site's HTML, and keeps what was parsed in the cache.
 */
class Markdown
{
    protected static ?MarkdownConverter $block = null;

    protected static ?MarkdownConverter $inline = null;

    /**
     * A line of Markdown, without a paragraph around it.
     */
    public static function inline(string $markdown): string
    {
        static::$inline ??= static::converter(new InlinesOnlyExtension);

        return trim(static::$inline->convert($markdown)->getContent());
    }

    public static function html(string $markdown): string
    {
        static::$block ??= static::converter(new CommonMarkCoreExtension, new TableExtension);

        return static::codeBlocks(static::headingIds(static::$block->convert($markdown)->getContent()));
    }

    /**
     * The cached value of a key, computed again when its version changes. One entry per key, so
     * the versions left behind by each deploy do not pile up in the cache.
     */
    public static function remember(string $key, string $version, Closure $callback): mixed
    {
        $cached = Cache::get($key);

        if (is_array($cached) && ($cached['version'] ?? null) === $version) {
            return $cached['value'];
        }

        Cache::forever($key, ['version' => $version, 'value' => $value = $callback()]);

        return $value;
    }

    /**
     * The version of the HTML: changes with this class and TALLKit's tk:code (which renders the code
     * blocks), so a new TALLKit release or a change here parses again.
     */
    public static function version(): string
    {
        return filemtime(__FILE__).':'.filemtime(base_path('vendor/datalogix/tallkit/resources/views/code/code.blade.php'));
    }

    /**
     * Renders each code block of the markdown as a tk:code titled with its language: highlighted
     * when it names one (Blade is shown as HTML), plain otherwise, always with a copy button.
     */
    protected static function codeBlocks(string $html): string
    {
        return preg_replace_callback(
            '/<pre><code(?: class="language-([\w-]+)")?>(.*?)<\/code><\/pre>/s',
            function (array $match) {
                $language = ['blade' => 'html', 'sh' => 'bash', 'shell' => 'bash'][$match[1]] ?? ($match[1] ?: null);

                return Blade::render('<tk:code :$code :$language :$title :highlight="$language !== null" copyable />', [
                    'code' => html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5),
                    'language' => $language,
                    'title' => $match[1] ?: null,
                ]);
            },
            $html,
        );
    }

    protected static function converter(object ...$extensions): MarkdownConverter
    {
        $environment = new Environment(['html_input' => 'escape', 'allow_unsafe_links' => false]);

        foreach ($extensions as $extension) {
            $environment->addExtension($extension);
        }

        return new MarkdownConverter($environment);
    }

    /**
     * Gives `<h2>` and `<h3>` an id, for the "On this page" index and anchor links.
     */
    protected static function headingIds(string $html): string
    {
        return preg_replace_callback(
            '/<(h[23])>(.*?)<\/\1>/s',
            fn (array $match) => '<'.$match[1].' id="'.Str::slug(html_entity_decode(strip_tags($match[2]))).'">'.$match[2].'</'.$match[1].'>',
            $html,
        );
    }
}
