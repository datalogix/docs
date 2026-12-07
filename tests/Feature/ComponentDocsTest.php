<?php

use App\Support\ComponentDocs;
use App\Support\Showcase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

test('a related line with several links gives one card per link, sharing the text', function () {
    $related = collect(ComponentDocs::get('layout')['related']);

    expect($related->pluck('label')->all())->toContain('Header', 'Aside', 'Footer', 'Sidebar', 'Nav', 'Main');

    foreach (['Header', 'Aside', 'Footer'] as $label) {
        $card = $related->firstWhere('label', $label);

        expect(strip_tags($card['text']))->toBe('the pieces, for a layout of your own.')
            ->and($card['text'])->not->toContain('<a');
    }
});

test('links joined by "with" in a related line give a card each', function () {
    $related = collect(ComponentDocs::get('button')['related']);

    expect($related->pluck('label')->all())->toContain('Dropdown', 'Menu')
        ->and($related->pluck('text')->implode(''))->not->toContain('<a');
});

test('a props group keeps its other tables in the note', function () {
    $groups = collect(ComponentDocs::get('credit-card')['reference']);

    $card = $groups->firstWhere('title', 'tk:credit-card');
    expect(collect($card['props'])->pluck('prop')->map(fn ($prop) => strip_tags($prop))->all())->toBe(['for', 'options'])
        ->and($card['note'])->toContain('Keys of')->toContain('<table')->toContain('holderName');

    $fields = $groups->firstWhere('title', 'tk:credit-card.fields');
    expect($fields['note'])->toContain('<table')->toContain('cc-exp-month');
});

test('a props group without a "Prop" table keeps its table in the note', function () {
    $group = collect(ComponentDocs::get('password')['reference'])->firstWhere('title', 'tk:password');

    expect($group['props'])->toBe([])
        ->and($group['note'])->toContain('Its defaults')->toContain('<table')->toContain('current-password');
});

test('the sentence introducing a table moved into the reference points to the reference', function () {
    $section = collect(ComponentDocs::get('toc')['sections'])->firstWhere('title', 'Customization');

    expect($section['html'])->not->toContain('prefix the attribute:')
        ->toContain('prefix the attribute (listed in the Reference above).')
        ->toContain('Classes and attributes on the tag go to the');

    $section = collect(ComponentDocs::get('time-picker')['sections'])->firstWhere('title', 'Customization');

    expect($section['html'])->toContain('Classes and attributes go to the field; the parts take prefixes (listed in the Reference above).');
});

test('the usage section gives the demo, then one example per heading', function () {
    $examples = collect(ComponentDocs::get('badge')['examples']);

    expect($examples->pluck('title')->all())->toBe(['Usage', 'Color and shape', 'Status dot', 'Link or action', 'Closable', 'Tags from data'])
        ->and($examples->first()['blade'])->toBe('<tk:badge>New</tk:badge>')
        ->and($examples->first()['description'])->toContain('A neutral gray pill');
});

test('an example joins its blade blocks and keeps its php apart', function () {
    $kbd = collect(ComponentDocs::get('kbd')['examples'])->firstWhere('title', 'Inside other components');
    $tags = collect(ComponentDocs::get('badge')['examples'])->firstWhere('title', 'Tags from data');

    expect(substr_count($kbd['blade'], '<tk:button'))->toBe(2)
        ->and($kbd['description'])->not->toContain('<tk:button')
        ->and($tags['php'])->toContain('public function removeTag')
        ->and($tags['blade'])->not->toContain('public function');
});

test('an example renders live only when it needs nothing from the page', function (string $blade, bool $live) {
    expect(ComponentDocs::isLive($blade))->toBe($live);
})->with([
    'plain tags' => ['<tk:badge color="green">Paid</tk:badge>', true],
    'alpine' => ['<div x-data="{ open: false }"><tk:badge x-on:click="open = true" /></div>', true],
    'own loop' => ["@foreach (['xs', 'sm'] as \$size)\n<tk:kbd :\$size>K</tk:kbd>\n@endforeach", true],
    'wire:key' => ["@foreach ([1, 2] as \$id)\n<tk:badge wire:key=\"b-{{ \$id }}\" />\n@endforeach", true],
    'outside variable' => ["@foreach (\$tags as \$tag)\n{{ \$tag->name }}\n@endforeach", false],
    'bound variable' => ['<tk:table :rows="$users" />', false],
    'shorthand variable' => ['<tk:badge :$color />', false],
    'livewire this' => ['<tk:badge :label="$this->title" />', false],
    'wire:click' => ['<tk:badge wire:click="filter(\'paid\')" />', false],
    'wire:model' => ['<tk:input wire:model="email" />', false],
    '$wire' => ['<tk:badge x-on:dismissed="$wire.dismiss()" />', false],
    'app class' => ['<tk:select :options="App\Models\Category::all()" />', false],
    'action item' => ["<tk:menu :items=\"[['label' => 'Sign out', 'action' => 'logout']]\" />", false],
    'modal confirm' => ['<tk:danger-zone modal:confirm="deleteAccount" />', false],
    'whole document' => ["<tk:html>\n    <tk:main>Hi</tk:main>\n</tk:html>", false],
]);

test('a page from the docs puts its extras in place of the doc example with the same title, then after them', function () {
    $html = $this->get('/components/badge')->assertOk()->getContent();

    $position = fn (string $id) => strpos($html, 'id="'.$id.'"');

    expect($position('color-and-shape'))->toBeLessThan($position('link-or-action'))
        ->and($position('tags-from-data'))->toBeLessThan($position('colors'))
        ->and(substr_count($html, 'id="closable"'))->toBe(1)
        ->and($html)->toContain('A close button sits at the end of the badge.')
        ->and($html)->not->toContain('`closable` adds a close button.');
});

test('no field of a doc example shares the state of the page examples', function () {
    // A field with `name` binds itself to the page property of that name (doc examples share the
    // page's Livewire component): a property the page's own examples also use would tie them together.
    $clashes = [];

    foreach (File::glob(resource_path('views/pages/*.blade.php')) as $file) {
        $slug = basename($file, '.blade.php');
        [$class, $markup] = array_pad(explode('?>', File::get($file), 2), 2, '');
        preg_match_all('/public\s+[\w?|\\\\]+\s+\$(\w+)/', $class, $properties);
        preg_match_all('/<x-showcase\.example\s(?:[^>"]|"[^"]*")*title="([^"]+)"/', $markup, $titles);
        $replaced = array_map('html_entity_decode', $titles[1]);

        foreach (ComponentDocs::get($slug)['examples'] ?? [] as $example) {
            if (! $example['live'] || in_array($example['title'], $replaced, true)) {
                continue;
            }

            preg_match_all('/(?<![\w:-])name="([^"]+)"/', $example['blade'], $names);

            foreach ($names[1] as $name) {
                $property = preg_split('/[.\[]/', $name)[0];
                $quoted = preg_quote($property, '/');
                $used = preg_match('/wire:model[\w.-]*="'.$quoted.'\b|\$'.$quoted.'\b|\$wire\.'.$quoted.'\b/', $markup);

                if (in_array($property, $properties[1], true) && $used) {
                    $clashes[] = "{$slug}: \"{$example['title']}\" has name=\"{$name}\", bound to \${$property}";
                }
            }
        }
    }

    expect($clashes)->toBe([]);
});

test('a link to another doc points to its site page, and to the reference for its props or a tag', function (string $href, string $url) {
    expect(ComponentDocs::url($href))->toBe($url);
})->with([
    'props' => ['button.md#props', '/components/button#reference'],
    'a tag' => ['input.md#tkinputviewable', '/components/input#input-viewable'],
    'the main tag' => ['input.md#tkinput', '/components/input#input'],
    'a section' => ['upload.md#storing-and-pruning-uploads', '/components/upload#storing-and-pruning-uploads'],
    'a guide' => ['shared-props.md#field-props', '/docs/shared-props#field-props'],
    'github' => ['https://github.com/datalogix/tallkit/blob/main/docs/card.md', '/components/card'],
    'not a doc' => ['https://laravel.com/docs', 'https://laravel.com/docs'],
]);

test('every link between the docs reaches a heading of its page', function () {
    $missing = $pages = [];

    foreach (Showcase::slugs()->merge(Showcase::guides()->pluck('slug'))->unique()->filter(ComponentDocs::exists(...)) as $slug) {
        preg_match_all('/\]\(([\w-]+\.md#[\w-]+)\)/', File::get(ComponentDocs::path($slug)), $links);

        foreach (array_unique($links[1]) as $href) {
            [$path, $anchor] = explode('#', ComponentDocs::url($href));
            $pages[$path] ??= $this->get($path)->getContent();

            if (! str_contains($pages[$path], 'id="'.$anchor.'"')) {
                $missing[] = "{$slug}: {$href}";
            }
        }
    }

    expect($missing)->toBe([]);
});

test('a parsed doc keeps one cache entry, replaced when the doc changes', function () {
    ComponentDocs::remember('docs-test', 'v1', fn () => 'first');

    expect(ComponentDocs::remember('docs-test', 'v1', fn () => 'again'))->toBe('first')
        ->and(ComponentDocs::remember('docs-test', 'v2', fn () => 'second'))->toBe('second')
        ->and(Cache::get('docs-test'))->toBe(['version' => 'v2', 'value' => 'second']);
});
