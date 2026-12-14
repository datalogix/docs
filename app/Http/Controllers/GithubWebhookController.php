<?php

namespace App\Http\Controllers;

use App\Support\Products;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

use function Illuminate\Support\defer;

/**
 * Takes the docs of a package as soon as its repository changes: a GitHub webhook (push events, JSON,
 * secret GITHUB_WEBHOOK_SECRET) on each repository of config/products.php calls it, and a push to the
 * branch the site reads (the package's `ref`, main by default) runs `docs:pull <package>` after the
 * response, so GitHub never waits on the download. The hourly `docs:pull` takes what a missed call left.
 */
class GithubWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = (string) config('services.github.webhook_secret');

        abort_if($secret === '', 404);

        $signature = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

        abort_unless(hash_equals($signature, (string) $request->header('X-Hub-Signature-256')), 403);

        if ($request->header('X-GitHub-Event') === 'ping') {
            return response()->json(['message' => 'pong']);
        }

        $product = Products::forRepository((string) $request->input('repository.full_name'));
        $ref = 'refs/heads/'.(Products::get((string) $product)['ref'] ?? 'main');

        if ($request->header('X-GitHub-Event') !== 'push' || $product === null || $request->input('ref') !== $ref) {
            return response()->json(['message' => 'Ignored.'], 202);
        }

        defer(fn () => Artisan::call('docs:pull', ['product' => $product, '--soft' => true]));

        return response()->json(['message' => "Pulling the docs of {$product}."], 202);
    }
}
