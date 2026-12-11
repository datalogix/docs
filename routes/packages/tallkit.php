<?php

// TALLKit's pages: the showcase (home, components index, one page per component), its guides and the
// endpoints its live examples fetch: TALLKit's `routes` in config/products.php. Loaded once per TALLKit
// domain by routes/web.php, so the routes carry no names (a name can only belong to one route).

use App\Packages\Tallkit\Showcase;
use App\Support\ProductDocs;
use Illuminate\Support\Facades\Route;

Route::view('/', 'packages.tallkit.home');
Route::view('/components', 'packages.tallkit.components');

// A component page is its doc: its examples (live when they can be) and its reference.
foreach (Showcase::slugs() as $slug) {
    Route::view('/components/'.$slug, 'packages.tallkit.component', ['slug' => $slug]);
}

Route::redirect('/docs', '/docs/introduction');

Route::view('/docs/blaze', 'packages.tallkit.blaze');

// A component's doc is a component page, with its live examples and reference.
Route::get('/docs/{slug}', fn (string $slug) => Showcase::isGuide($slug)
    ? view('site.product-guide', [
        'product' => 'tallkit',
        'guide' => $guide = ProductDocs::guide('tallkit', $slug) ?? abort(404),
        'live' => ProductDocs::liveExamples('tallkit', $guide),
    ])
    : (Showcase::slugs()->contains($slug) ? redirect('/components/'.$slug, 301) : abort(404))
)->where('slug', '[\w-]+');

// The docs' `<tk:fetchable url="/reports/sales" chart="...">`: one URL for every chart library, so it
// answers in the format of the component page that asks (its Referer; Fetchable's draws it with
// Chart.js), with `?year=` changing the data.
Route::get('/reports/sales', function () {
    $sales = request('year') == 2025 ? [38, 42, 51, 47, 60, 66] : [30, 40, 45, 50, 49, 60];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];

    return match (basename((string) parse_url((string) request()->header('referer'), PHP_URL_PATH))) {
        'apexcharts' => response()->json([
            'chart' => ['type' => 'bar', 'height' => 300],
            'series' => [['name' => 'Sales', 'data' => $sales]],
            'xaxis' => ['categories' => $months],
        ]),
        'echarts' => response()->json([
            'tooltip' => ['trigger' => 'axis'],
            'xAxis' => ['type' => 'category', 'data' => $months],
            'yAxis' => ['type' => 'value'],
            'series' => [['name' => 'Sales', 'type' => 'bar', 'data' => $sales]],
        ]),
        'frappe-charts' => response()->json([
            'type' => 'bar',
            'data' => ['labels' => $months, 'datasets' => [['name' => 'Sales', 'values' => $sales]]],
        ]),
        'chart', 'chartjs', 'fetchable' => response()->json([
            'type' => 'bar',
            'data' => ['labels' => $months, 'datasets' => [['label' => 'Sales', 'data' => $sales]]],
        ]),
        default => abort(404),
    };
});

Route::get('/apexcharts-response', fn () => response()->json(['chart' => ['type' => 'line', 'height' => 200, 'animations' => ['enabled' => false]], 'series' => [['name' => 'F', 'data' => [request('n', 1), 2, 3]]]]));
Route::get('/apexcharts-frappe-response', fn () => response()->json(['type' => 'bar', 'data' => ['labels' => ['x', 'y'], 'datasets' => [['name' => 'A', 'values' => [1, 2]]]]]));
Route::get('/chartjs-response', fn () => response()->json(['type' => 'pie', 'data' => ['labels' => ['x', 'y'], 'datasets' => [['data' => [1, 2]]]]]));
Route::get('/fetchable-response', fn () => response()->json(['message' => 'Hello World']));

// The endpoints the Fetchable doc's examples request.
Route::get('/api/status', fn () => response()->json([
    'status' => 'operational',
    'message' => 'All systems operational',
    'checked_at' => now()->toIso8601String(),
    ...(request()->boolean('verbose') ? ['services' => [
        'api' => 'operational',
        'database' => 'operational',
        'queue' => 'operational',
        'mail' => 'degraded',
    ]] : []),
]));
Route::get('/api/orders/summary', fn () => response()->json(['open' => 18, 'shipped' => 42, 'cancelled' => 3]));
Route::get('/api/reports/unavailable', fn () => response()->json(['message' => 'The report service is under maintenance.'], 503));

// The Loadable doc's "Your own states" example: a list of items with a `name`.
Route::get('/api/items', fn () => response()->json([
    ['id' => 1, 'name' => 'Ada Lovelace'],
    ['id' => 2, 'name' => 'Grace Hopper'],
    ['id' => 3, 'name' => 'Alan Turing'],
]));

Route::get('/reports/heavy', function () {
    sleep(1);

    return response()->json([
        'period' => 'Q3 2026',
        'orders' => 12480,
        'revenue' => 1846320.5,
        'average_ticket' => 147.94,
        'top_product' => 'Wireless headphones',
    ]);
});
