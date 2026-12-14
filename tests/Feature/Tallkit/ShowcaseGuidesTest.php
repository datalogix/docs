<?php

use App\Packages\Tallkit\Showcase;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/tallkit-guides');
    File::deleteDirectory($this->folder);
    File::copyDirectory(base_path('vendor/datalogix/tallkit/docs'), $this->folder);
    config(['products.tallkit.docs' => $this->folder]);
});

afterEach(fn () => File::deleteDirectory($this->folder));

test('without docs/README.md the guides are the site\'s list, under Guides', function () {
    File::delete($this->folder.'/README.md');

    expect(array_keys(Showcase::menu()))->toBe(['Guides', 'Layouts', 'Components'])
        ->and(Showcase::guides()->pluck('slug')->take(5)->all())->toBe(['introduction', 'installation', 'scripts', 'configuration', 'blaze']);
});

test('docs/README.md groups and orders the guides, with the Blaze benchmark after the configuration', function () {
    File::put($this->folder.'/README.md', "# Documentation\n\n## Getting started\n\n- [Start here](introduction.md): what it is\n- [Configuration](configuration.md): the config\n- [Button](button.md): a component, left out\n\n## Guides\n\n- [Colors](colors.md): palettes\n");

    $menu = Showcase::menu();

    expect(array_keys($menu))->toBe(['Getting started', 'Guides', 'Layouts', 'Components'])
        ->and($menu['Getting started']->pluck('label')->all())->toBe(['Start here', 'Configuration', 'Blaze benchmark'])
        ->and($menu['Guides']->pluck('href')->all())->toBe(['/docs/colors'])
        ->and(Showcase::isGuide('colors'))->toBeTrue()
        ->and(Showcase::isGuide('button'))->toBeFalse()
        ->and(Showcase::isGuide('scripts'))->toBeFalse();

    $this->get('/docs/blaze')->assertOk()->assertSee('Getting started');
    $this->get('/docs/scripts')->assertNotFound();
});

test('without the configuration guide, the Blaze benchmark ends the Guides', function () {
    File::put($this->folder.'/README.md', "# Documentation\n\n## Basics\n\n- [Introduction](introduction.md)\n");

    expect(Showcase::guideGroups()['Basics']->pluck('slug')->all())->toBe(['introduction'])
        ->and(Showcase::guideGroups()['Guides']->pluck('slug')->all())->toBe(['blaze']);
});
