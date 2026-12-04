<?php

namespace App\Support;

/**
 * Formats the Blade code shown on the site: a tag with more than one attribute gets one attribute
 * per line, indented one level under the tag, with its closing `>` or `/>` back on the tag's indent.
 * Quoted values (`:items="[...]"`, `x-on:click="a > b"`), echoes (`{{ $attributes }}`) and directives
 * (`@class([...])`) are read as one attribute each and kept as written.
 */
class BladeFormatter
{
    protected const INDENT = '    ';

    public static function attributesPerLine(string $code): string
    {
        $out = '';
        $length = strlen($code);
        $i = 0;

        while ($i < $length) {
            // Blade comments, PHP blocks and HTML comments are copied as they are.
            foreach (['{{--' => '--}}', '<?php' => '?>', '<!--' => '-->', '@php' => '@endphp'] as $open => $close) {
                if (substr_compare($code, $open, $i, strlen($open)) === 0) {
                    $end = strpos($code, $close, $i + strlen($open));
                    $end = $end === false ? $length : $end + strlen($close);
                    $out .= substr($code, $i, $end - $i);
                    $i = $end;

                    continue 2;
                }
            }

            if ($code[$i] === '<' && preg_match('/\G<([A-Za-z][\w:.\-]*)/', $code, $match, 0, $i)) {
                $tag = static::readTag($code, $i + strlen($match[0]));

                if ($tag !== null) {
                    [$attributes, $selfClosing, $end] = $tag;

                    if (count($attributes) < 2) {
                        $out .= substr($code, $i, $end - $i);
                        $i = $end;

                        continue;
                    }

                    $indent = static::lineIndent($out);
                    $out .= static::writeTag($match[1], $attributes, $selfClosing, $indent);
                    $i = $end;

                    // Text and the closing tag right after it, on the same line, go on lines of their own.
                    if (! $selfClosing && preg_match('/\G([^\n<]*\S[^\n<]*)<\/'.preg_quote($match[1], '/').'>/', $code, $inline, 0, $i)) {
                        $out .= "\n".$indent.self::INDENT.trim($inline[1])."\n".$indent.'</'.$match[1].'>';
                        $i += strlen($inline[0]);
                    }

                    continue;
                }
            }

            $out .= $code[$i++];
        }

        return $out;
    }

    /**
     * The attributes of the tag whose name ends at $i, whether it closes with `/>`, and the offset
     * after it; null when the tag does not close (not a tag after all).
     *
     * @return array{0: array<int, string>, 1: bool, 2: int}|null
     */
    protected static function readTag(string $code, int $i): ?array
    {
        $length = strlen($code);
        $attributes = [];

        while ($i < $length) {
            while ($i < $length && ctype_space($code[$i])) {
                $i++;
            }

            if ($i >= $length) {
                return null;
            }

            if ($code[$i] === '>') {
                return [$attributes, false, $i + 1];
            }

            if (substr_compare($code, '/>', $i, 2) === 0) {
                return [$attributes, true, $i + 2];
            }

            $start = $i;

            if (substr_compare($code, '{{', $i, 2) === 0 || substr_compare($code, '{!!', $i, 3) === 0) {
                $close = $code[$i + 1] === '!' ? '!!}' : '}}';
                $end = strpos($code, $close, $i);

                if ($end === false) {
                    return null;
                }

                $i = $end + strlen($close);
            } elseif ($code[$i] === '@' && preg_match('/\G@\w+(?=\s*\()/', $code, $directive, 0, $i)) {
                $i = static::skipParentheses($code, $i + strlen($directive[0]));
            } else {
                while ($i < $length && ! ctype_space($code[$i]) && ! in_array($code[$i], ['=', '>', '"', "'"], true)
                    && substr_compare($code, '/>', $i, 2) !== 0) {
                    $i++;
                }

                if ($i < $length && $code[$i] === '=') {
                    $i++;

                    if ($i < $length && ($code[$i] === '"' || $code[$i] === "'")) {
                        $end = strpos($code, $code[$i], $i + 1);

                        if ($end === false) {
                            return null;
                        }

                        $i = $end + 1;
                    } else {
                        while ($i < $length && ! ctype_space($code[$i]) && $code[$i] !== '>') {
                            $i++;
                        }
                    }
                }
            }

            if ($i === $start) {
                return null;
            }

            $attributes[] = substr($code, $start, $i - $start);
        }

        return null;
    }

    protected static function skipParentheses(string $code, int $i): int
    {
        $length = strlen($code);
        $depth = 0;
        $quote = null;

        for (; $i < $length; $i++) {
            $char = $code[$i];

            if ($quote !== null) {
                if ($char === $quote && $code[$i - 1] !== '\\') {
                    $quote = null;
                }

                continue;
            }

            if ($char === '"' || $char === "'") {
                $quote = $char;
            } elseif ($char === '(') {
                $depth++;
            } elseif ($char === ')' && --$depth === 0) {
                return $i + 1;
            }
        }

        return $length;
    }

    /**
     * @param  array<int, string>  $attributes
     */
    protected static function writeTag(string $name, array $attributes, bool $selfClosing, string $indent): string
    {
        $lines = array_map(fn (string $attribute) => $indent.self::INDENT.$attribute, $attributes);

        return '<'.$name."\n".implode("\n", $lines)."\n".$indent.($selfClosing ? '/>' : '>');
    }

    /**
     * The indentation of the line the output is on.
     */
    protected static function lineIndent(string $out): string
    {
        $line = substr($out, strrpos($out, "\n") === false ? 0 : strrpos($out, "\n") + 1);

        return substr($line, 0, strlen($line) - strlen(ltrim($line)));
    }
}
