<?php

use App\Packages\LaravelDatatable\LiveExamples;
use App\Packages\LaravelDatatable\Models\Post;
use App\Packages\LaravelDatatable\PostSeeder;
use App\Support\LiveComponents;
use App\Support\LiveExamples as Contract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\Livewire;

uses(RefreshDatabase::class);

const LIVE_BLOCK = <<<'MD'
    ```php live
    use App\Models\Post;
    use Datalogix\DataTable\Columns\TextColumn;
    use Datalogix\DataTable\DataTableBuilder;

    public function table(): DataTableBuilder
    {
        return DataTableBuilder::make()->for(Post::class)->column(TextColumn::make('title'));
    }
    ```
    MD;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/live-examples');
    File::deleteDirectory($this->folder);
    File::ensureDirectoryExists($this->folder);
    config(['products.laravel-datatable.docs' => $this->folder]);

    File::put($this->folder.'/README.md', "# Documentation\n\n- [Tables](tables.md): tables\n");
    File::put($this->folder.'/tables.md', "# Tables\n\nA table.\n\n## Example\n\nSee it run.\n\n".LIVE_BLOCK."\n\n## Rendering\n\nMore.\n");
});

afterEach(fn () => File::deleteDirectory($this->folder));

test('a live block shows as code when its product runs none', function () {
    config(['products.laravel-datatable.live' => null]);

    $html = $this->get('http://laravel-datatable.test/docs/tables')->assertOk()->getContent();

    expect($html)->toContain('DataTableBuilder::make()')
        ->not->toContain('data-live-example')
        ->not->toContain('LIVEEXAMPLE')
        ->not->toContain('<!--live:')
        ->not->toContain('php live');
});

test('a live block runs in an example box, above its code, through the product\'s runner', function () {
    Livewire::component('fake-live-example', new class extends Component
    {
        public function render(): string
        {
            return '<div>fake table running</div>';
        }
    });

    app()->instance(LiveExamples::class, new class implements Contract
    {
        public function component(string $code): ?string
        {
            return str_contains($code, 'TextColumn::make') ? 'fake-live-example' : null;
        }

        public function code(string $code): string
        {
            return $code;
        }
    });

    $html = $this->get('http://laravel-datatable.test/docs/tables')->assertOk()->getContent();

    expect($html)->toContain('data-live-example')->toContain('fake table running')->toContain('DataTableBuilder::make()');
    expect(strpos($html, 'fake table running'))->toBeLessThan(strpos($html, 'DataTableBuilder::make()'))
        ->and(strpos($html, 'See it run.'))->toBeLessThan(strpos($html, 'fake table running'));
});

test('a live block runs as a real table on the sample posts', function () {
    $this->seed(PostSeeder::class);
    File::deleteDirectory(LiveComponents::folder(LiveExamples::PACKAGE));

    $html = $this->get('http://laravel-datatable.test/docs/tables')->assertOk()->getContent();

    expect($html)->toContain('data-live-example')
        ->toContain('datalogixDataTable(')
        ->toContain(e(Post::query()->orderBy('id')->value('title')))
        ->and(File::glob(LiveComponents::folder(LiveExamples::PACKAGE).'/Example*.php'))->toHaveCount(1);
})->skip(! LiveExamples::available(), 'datalogix/laravel-datatable is not installed');

test('a live block that fails shows as code and leaves its page whole', function () {
    app()->instance(LiveExamples::class, new class implements Contract
    {
        public function component(string $code): ?string
        {
            throw new RuntimeException('A package the example needs is missing.');
        }

        public function code(string $code): string
        {
            return $code;
        }
    });

    $html = $this->get('http://laravel-datatable.test/docs/tables')->assertOk()->getContent();

    expect($html)->not->toContain('data-live-example')->toContain('DataTableBuilder::make()')->toContain('Rendering');
});

test('a block becomes a component with the sample posts and no query string', function () {
    $code = "use App\\Models\\Post;\nuse Foo\\Bar as Baz;\nuse Datalogix\\DataTable\\DataTableBuilder;\n\npublic function posts(): DataTableBuilder\n{\n    return DataTableBuilder::make()->for(Post::class);\n}\n";
    [$imports, $body, $view] = LiveExamples::parts($code);

    expect($imports)->toContain('App\\Packages\\LaravelDatatable\\Models\\Post', 'Foo\\Bar as Baz', 'Datalogix\\DataTable\\Livewire\\Concerns\\InteractsWithDataTable')
        ->not->toContain('App\\Models\\Post')
        ->and(array_count_values($imports)['Datalogix\\DataTable\\DataTableBuilder'])->toBe(1)
        ->and($body)->toContain('public function posts(): DataTableBuilder', 'protected function queryStringInteractsWithDataTableFilters(): array')
        ->and($view)->toContain(':builder="$this->posts()"');
});

test('the sample posts are put back the same on every run', function () {
    $this->artisan('laravel-datatable:reset-posts')->expectsOutput(PostSeeder::COUNT.' sample posts.')->assertSuccessful();
    $first = Post::query()->orderBy('id')->get(['title', 'status', 'rating', 'views', 'featured'])->toArray();

    Post::query()->update(['featured' => true, 'status' => 'archived']);
    $this->artisan('laravel-datatable:reset-posts')->assertSuccessful();

    expect(Post::query()->orderBy('id')->get(['title', 'status', 'rating', 'views', 'featured'])->toArray())->toBe($first)
        ->and(Post::query()->count())->toBe(PostSeeder::COUNT)
        ->and(Post::query()->first()->author)->not->toBeNull()
        ->and(Post::query()->where('status', 'draft')->whereNotNull('published_at')->exists())->toBeFalse()
        ->and(Post::query()->distinct()->pluck('status')->sort()->values()->all())->toBe(['archived', 'draft', 'published']);
});

test('the reset runs every hour', function () {
    $this->artisan('schedule:list')->expectsOutputToContain('laravel-datatable:reset-posts')->assertSuccessful();
});
