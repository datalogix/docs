<?php

use App\Support\ExampleCode;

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
