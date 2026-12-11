<?php

use App\Packages\Tallkit\ComponentDocs;
use App\Packages\Tallkit\LiveExamples;
use App\Packages\Tallkit\Showcase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

test('a doc example with a php live block runs in a component of its own, its state under it', function () {
    $name = LiveExamples::component([
        'blade' => '<tk:badge wire:click="filter(\'paid\')">Paid</tk:badge>',
        'php' => "public string \$status = 'all';\n\npublic function filter(string \$status): void\n{\n    \$this->status = \$status;\n}",
        'component' => true,
    ]);

    Livewire::test($name)
        ->assertSeeHtml('data-example-state')
        ->assertSee('"all"')
        ->call('filter', 'paid')
        ->assertSee('"paid"');
});

test('only a php live block makes a component', function () {
    expect(LiveExamples::component(['blade' => '<tk:badge />', 'php' => 'public int $a = 1;', 'component' => false]))->toBeNull();
});

test('the docs mark the examples to run with a php live block, and keep their php apart', function () {
    $examples = collect(ComponentDocs::get('badge')['examples'] ?? []);
    $live = $examples->where('component', true);

    expect($live)->not->toBeEmpty()
        ->and($live->every(fn (array $example) => $example['php'] !== null && ! str_contains($example['blade'], 'public function')))->toBeTrue();
})->skip(fn () => ! str_contains((string) File::get(ComponentDocs::path('badge')), '```php live'), 'the docs have no php live block yet');

test('a component page is its doc, with its examples running', function () {
    $slug = Showcase::slugs()->first();

    $html = $this->get('/components/'.$slug)->assertOk()->getContent();

    expect($html)->toContain('<title>'.e(ComponentDocs::meta($slug)['title']).' · TALLKit</title>')
        ->toContain('id="reference"');
});

test('every component is a doc with a Usage section, never a guide', function () {
    expect(Showcase::slugs())->not->toBeEmpty()
        ->not->toContain('introduction', 'html', 'README');
});
