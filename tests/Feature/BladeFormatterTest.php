<?php

use App\Support\BladeFormatter;

test('a tag with several attributes gets one per line', function () {
    expect(BladeFormatter::attributesPerLine('<tk:button size="sm" icon="mdi:plus">Add</tk:button>'))
        ->toBe("<tk:button\n    size=\"sm\"\n    icon=\"mdi:plus\"\n>\n    Add\n</tk:button>");
});

test('a self-closing tag closes with /> on the tag indent', function () {
    expect(BladeFormatter::attributesPerLine("<div>\n    <tk:input name=\"email\" required />\n</div>"))
        ->toBe("<div>\n    <tk:input\n        name=\"email\"\n        required\n    />\n</div>");
});

test('a tag with one attribute or none stays as written', function () {
    $code = "<div class=\"grid gap-4\">\n    <tk:separator />\n</div>";

    expect(BladeFormatter::attributesPerLine($code))->toBe($code);
});

test('quoted values, echoes and directives are one attribute each', function () {
    $code = '<div x-on:click="a > b" wire:key="plan-{{ $loop->index }}" {{ $attributes->merge([\'a\' => 1]) }} @class([\'p-2\', \'hidden\' => $x > 1]) :items="[\'a\' => \'b\']">';

    expect(BladeFormatter::attributesPerLine($code))->toBe(implode("\n", [
        '<div',
        '    x-on:click="a > b"',
        '    wire:key="plan-{{ $loop->index }}"',
        '    {{ $attributes->merge([\'a\' => 1]) }}',
        '    @class([\'p-2\', \'hidden\' => $x > 1])',
        '    :items="[\'a\' => \'b\']"',
        '>',
    ]));
});

test('alpine shorthands and bound shorthands are attributes', function () {
    expect(BladeFormatter::attributesPerLine('<tk:danger-zone @confirmed="removed = true" :$align />'))
        ->toBe("<tk:danger-zone\n    @confirmed=\"removed = true\"\n    :\$align\n/>");
});

test('a tag already split one per line comes out the same', function () {
    $code = "<tk:stepper\n    current=\"2\"\n    :items=\"[\n        ['label' => 'Cart'],\n    ]\"\n/>";

    expect(BladeFormatter::attributesPerLine($code))->toBe($code);
});

test('a tag split with two attributes on a line is normalized', function () {
    expect(BladeFormatter::attributesPerLine("<tk:input\n    name=\"a\" label=\"A\"\n/>"))
        ->toBe("<tk:input\n    name=\"a\"\n    label=\"A\"\n/>");
});

test('comments, php blocks, closing tags and text comparisons are left alone', function () {
    $code = "{{-- <tk:a b=\"1\" c=\"2\" /> --}}\n@php \$x = '<b class=\"a\" id=\"b\">'; @endphp\n<p>1 < 2 and 3 > 2</p>";

    expect(BladeFormatter::attributesPerLine($code))->toBe($code);
});
