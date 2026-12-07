<?php

use App\Support\ExampleCode;
use Illuminate\Support\Facades\Blade;

/**
 * The code an <x-showcase.example> shows, as captured when its view compiles.
 */
function exampleSource(string $inner, string $attributes = 'title="Example"'): string
{
    preg_match("/source' => '([A-Za-z0-9+\\/=]*)'/", Blade::compileString("<x-showcase.example {$attributes}>{$inner}</x-showcase.example>"), $match);

    return base64_decode($match[1] ?? '');
}

test('an example shows the blade written inside it, dedented, with tk: tags', function () {
    expect(exampleSource("\n        <tk:button>Save</tk:button>\n        <x-tk::badge>New</x-tk::badge>\n    "))
        ->toBe("<tk:button>Save</tk:button>\n<tk:badge>New</tk:badge>");
});

test('an example leaves the demo parts and the preview source out of its code', function () {
    $code = exampleSource(<<<'BLADE'

        <tk:preview>
            <tk:button>Save</tk:button>
        </tk:preview>
        {{-- demo --}}
        <p>Shown live only</p>
        {{-- /demo --}}
        <tk:text>Saved: {{-- demo --}}<span>yes</span>{{-- /demo --}}</tk:text>

    BLADE);

    expect($code)->toBe("<tk:preview>\n    <tk:button>Save</tk:button>\n</tk:preview>\n<tk:text>Saved: </tk:text>");
});

test('an example puts each attribute of a tag with several on its own line', function () {
    expect(exampleSource('<tk:button variant="outline" color="red">Delete</tk:button>'))
        ->toBe("<tk:button\n    variant=\"outline\"\n    color=\"red\"\n>\n    Delete\n</tk:button>");
});

test('the livewire code wraps the class and the blade in a single-file component', function () {
    $code = ExampleCode::livewire(<<<'PHP'
        public string $name = '';

        public function save(): void {}
        PHP, '<tk:input wire:model="name" />');

    expect($code)->toBe(<<<'CODE'
        <?php

        use Livewire\Component;

        new class extends Component {
            public string $name = '';

            public function save(): void {}
        };
        ?>

        <div>
            <tk:input wire:model="name" />
        </div>
        CODE);
});

test('the livewire code imports the names it uses and turns known traits into uses', function () {
    $code = ExampleCode::livewire(<<<'PHP'
        use WithPagination;
        use App\Support\Helper;

        #[Validate('required')]
        public ?DateRange $range = null;

        #[Computed]
        public function users()
        {
            return User::paginate();
        }
        PHP, '<tk:table />');

    expect($code)
        ->toContain("use App\\Models\\User;\nuse App\\Support\\Helper;\nuse Livewire\\Attributes\\Computed;\nuse Livewire\\Attributes\\Validate;\nuse Livewire\\Component;\nuse Livewire\\WithPagination;\nuse TALLKit\\Livewire\\DateRange;")
        ->toContain("new class extends Component {\n    use WithPagination;\n\n    #[Validate('required')]")
        ->not->toContain('use Helper;');
});

test('the livewire code keeps a heredoc as written, even a line that reads like an import', function () {
    $code = ExampleCode::livewire(<<<'PHP'
        public string $code = <<<'TEXT'
        use Livewire\Volt;
        TEXT;
        PHP, '<tk:code :code="$code" />');

    expect($code)->toContain("    use Livewire\\Volt;\n")
        ->not->toContain("use Livewire\\Volt;\nuse Livewire\\Component;");
});
