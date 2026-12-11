<?php

use Illuminate\Support\Facades\Artisan;

function githubWebhook(string $event, array $payload, ?string $secret = 'webhook-secret')
{
    $body = json_encode($payload);

    return test()->call('POST', '/webhooks/github', server: [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_GITHUB_EVENT' => $event,
        'HTTP_X_HUB_SIGNATURE_256' => 'sha256='.hash_hmac('sha256', $body, (string) $secret),
    ], content: $body);
}

beforeEach(function () {
    config(['services.github.webhook_secret' => 'webhook-secret']);
    $this->withoutDefer();
});

test('a push to the branch the site reads pulls that package docs', function () {
    Artisan::shouldReceive('call')->once()->with('docs:pull', ['product' => 'laravel-datatable', '--soft' => true]);

    githubWebhook('push', ['ref' => 'refs/heads/main', 'repository' => ['full_name' => 'datalogix/laravel-datatable']])
        ->assertAccepted()
        ->assertJson(['message' => 'Pulling the docs of laravel-datatable.']);
});

test('a push to another branch, another repository or another event is ignored', function (string $event, array $payload) {
    Artisan::shouldReceive('call')->never();

    githubWebhook($event, $payload)->assertAccepted()->assertJson(['message' => 'Ignored.']);
})->with([
    'another branch' => ['push', ['ref' => 'refs/heads/feature', 'repository' => ['full_name' => 'datalogix/tallkit']]],
    'another repository' => ['push', ['ref' => 'refs/heads/main', 'repository' => ['full_name' => 'datalogix/other']]],
    'another event' => ['release', ['action' => 'published', 'repository' => ['full_name' => 'datalogix/tallkit']]],
]);

test('github ping answers', function () {
    githubWebhook('ping', ['zen' => 'Keep it simple.'])->assertOk()->assertJson(['message' => 'pong']);
});

test('a call with a wrong signature is refused', function () {
    Artisan::shouldReceive('call')->never();

    githubWebhook('push', ['ref' => 'refs/heads/main', 'repository' => ['full_name' => 'datalogix/tallkit']], 'wrong')
        ->assertForbidden();
});

test('without a secret the webhook is off', function () {
    config(['services.github.webhook_secret' => null]);

    githubWebhook('push', ['ref' => 'refs/heads/main', 'repository' => ['full_name' => 'datalogix/tallkit']])
        ->assertNotFound();
});
