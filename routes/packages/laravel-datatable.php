<?php

// Laravel Datatable's pages: its home (a live table and what the package does) and its guides
// (routes/docs.php). Its `routes` in config/products.php, loaded once per domain by routes/web.php.

use App\Support\ProductDocs;
use App\Support\Products;
use Illuminate\Support\Facades\Route;

require base_path('routes/docs.php');

// The table of the home: read-only (nothing on the page changes the sample posts).
$demo = <<<'PHP'
    use App\Models\Post;
    use Datalogix\DataTable\Columns\BadgeColumn;
    use Datalogix\DataTable\Columns\DateColumn;
    use Datalogix\DataTable\Columns\NumberColumn;
    use Datalogix\DataTable\Columns\TextColumn;
    use Datalogix\DataTable\Columns\UserColumn;
    use Datalogix\DataTable\DataTableBuilder;

    public function table(): DataTableBuilder
    {
        return DataTableBuilder::make()
            ->for(Post::query()->with('author'))
            ->column(
                TextColumn::make('title')->searchable()->sortable()->truncate(36),
                UserColumn::make('author'),
                BadgeColumn::make('status')
                    ->colors(['draft' => 'zinc', 'published' => 'green', 'archived' => 'amber'])
                    ->formatUsing(fn ($status) => ucfirst($status))
                    ->filterable(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']),
                NumberColumn::make('views')->sortable(),
                DateColumn::make('published_at', label: 'Published')->since()->sortable(),
            )
            ->sort('published_at', 'desc')
            ->perPage(5);
    }
    PHP;

Route::get('/', function () use ($key, $demo) {
    ProductDocs::firstHref($key) ?? abort(404);

    return view('packages.laravel-datatable.home', [
        'product' => $key,
        'table' => ProductDocs::liveExample($key, $demo, 'home-demo'),
        'code' => app(Products::get($key)['live'])->code($demo),
    ]);
});
