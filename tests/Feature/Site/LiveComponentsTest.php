<?php

use App\Support\LiveComponents;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

beforeEach(fn () => File::deleteDirectory(LiveComponents::folder('testing-package')));
afterEach(fn () => File::deleteDirectory(LiveComponents::folder('testing-package')));

test('code becomes a Livewire component, written once and named by what it is made of', function () {
    $name = LiveComponents::make('testing-package', "public int \$count = 1;\n\npublic function add(): void\n{\n    \$this->count += Str::length('ab');\n}", '<div>Count: {{ $count }}</div>', ['Illuminate\Support\Str']);

    expect($name)->toStartWith('testing-package-example')
        ->and(LiveComponents::make('testing-package', "public int \$count = 1;\n\npublic function add(): void\n{\n    \$this->count += Str::length('ab');\n}", '<div>Count: {{ $count }}</div>', ['Illuminate\Support\Str']))->toBe($name)
        ->and(File::glob(LiveComponents::folder('testing-package').'/Example*.php'))->toHaveCount(1);

    Livewire::test($name)->assertSee('Count: 1')->call('add')->assertSee('Count: 3');
});

test('the components written before are registered again for the next requests', function () {
    $name = LiveComponents::make('testing-package', 'public string $word = "hi";', '<div>{{ $word }}</div>');

    LiveComponents::registerAll('testing-package');

    Livewire::test($name)->assertSee('hi');
});

test('use lines are split from the code', function () {
    [$imports, $body] = LiveComponents::splitImports("use Foo\\Bar;\nuse Baz\\Qux as Quux;\n\npublic int \$a = 1;");

    expect($imports)->toBe(['Foo\Bar', 'Baz\Qux as Quux'])->and($body)->toBe('public int $a = 1;');
});
