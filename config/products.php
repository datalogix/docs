<?php

use App\Support\LiveExamples;
use App\Support\Site;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
|
| Every Datalogix package documented by this app, each on its own domains, by its name, and under
| /<package> on any host no package claims (datalogix.com.br/tallkit). A package that
| only has guides needs the first group of options; the others are for what goes beyond them.
|
| Every package:
|
| - name         Its brand on the site
| - description  One sentence, on the page that lists every package and in the meta description
| - repository   Its GitHub repository, whose docs/ folder is the source (docs/README.md is the menu)
|
| Optional:
|
| - icon         Its icon (a box by default)
| - ref          The branch or tag its docs come from (main by default)
| - paths        Other names for its path on those hosts, redirected to /<package>
| - plugins      Its plugins, by key, each set like a package (its parent's icon by default), but listed
|                under it instead of among the packages and served on its site, at /plugin/<name>: the key
|                without the parent's (laravel-guardian.datalogix.com.br/plugin/account)
|
| Found by the package's name, set here only to replace it:
|
| - domains      Every host it answers on, the public one first: <package>.datalogix.com.br,
|                <package>.localhost (`composer dev`) and <package>.test (Laravel Herd: `herd link
|                <package>`). A list set here replaces all of them
| - docs         The folder its docs are read from, storage/app/docs/<package>, which `php artisan docs:pull`
|                fills; <PACKAGE>_DOCS_PATH in .env reads a local clone instead (../<package>/docs)
| - routes       routes/packages/<package>.php, when it exists: its own pages, with its home at `/`. Without
|                it, routes/docs.php: its guides, `/` going to the first one
| - live         App\Packages\<Package>\LiveExamples, when it exists (an App\Support\LiveExamples): it runs
|                the ```php live blocks of its docs. Without it they show as code only
| - site         App\Packages\<Package>\Site, when it exists (an App\Support\Site): what its site does in a
|                way of its own (menu, logo, links, pages). Without it, its guides
|
*/

$found = function (string $package) {
    $routes = 'routes/packages/'.$package.'.php';
    $namespace = 'App\\Packages\\'.Str::studly($package);

    return [
        'domains' => [$package.'.datalogix.com.br', $package.'.localhost', $package.'.test'],
        'docs' => env(strtoupper(str_replace('-', '_', $package)).'_DOCS_PATH', 'storage/app/docs/'.$package),
        'routes' => is_file(base_path($routes)) ? $routes : null,
        'live' => is_a($namespace.'\\LiveExamples', LiveExamples::class, true) ? $namespace.'\\LiveExamples' : null,
        'site' => is_a($namespace.'\\Site', Site::class, true) ? $namespace.'\\Site' : Site::class,
    ];
};

$products = [

    'tallkit' => [
        'name' => 'TALLKit',
        'description' => 'Blade components for the TALL stack: Tailwind CSS, Alpine.js, Laravel and Livewire.',
        'repository' => 'datalogix/tallkit',
    ],

    'laravel-datatable' => [
        'name' => 'Laravel Datatable',
        'description' => 'Server-driven data tables for Laravel and Livewire.',
        'repository' => 'datalogix/laravel-datatable',

        'icon' => 'mdi:table-large',
        'paths' => ['datatable'],
    ],

    'laravel-guardian' => [
        'name' => 'Laravel Guardian',
        'description' => 'Authentication for Laravel, with Livewire or Inertia pages and plugins for two-factor, social login and more.',
        'repository' => 'datalogix/laravel-guardian',

        'icon' => 'mdi:shield-lock',
        'paths' => ['guardian'],

        'plugins' => [

            'laravel-guardian-account' => [
                'name' => 'Laravel Guardian Account',
                'description' => 'Account pages for Laravel Guardian: the account page, profile, password update and e-mail change.',
                'repository' => 'datalogix/laravel-guardian-account',
            ],

            'laravel-guardian-activity' => [
                'name' => 'Laravel Guardian Activity',
                'description' => 'Account activity for Laravel Guardian: what happens to each account, kept and listed to its user.',
                'repository' => 'datalogix/laravel-guardian-activity',
            ],

            'laravel-guardian-br' => [
                'name' => 'Laravel Guardian BR',
                'description' => 'Brazilian identifiers for Laravel Guardian: log in with a CPF or a CNPJ, and their validation rules.',
                'repository' => 'datalogix/laravel-guardian-br',
            ],

            'laravel-guardian-devices' => [
                'name' => 'Laravel Guardian Devices',
                'description' => 'Known devices for Laravel Guardian: the browsers each user logged in from, and the logins from a new one.',
                'repository' => 'datalogix/laravel-guardian-devices',
            ],

            'laravel-guardian-email-login' => [
                'name' => 'Laravel Guardian E-mail Login',
                'description' => 'Logging in by e-mail for Laravel Guardian: users log in with a link or a code sent by e-mail, instead of the password.',
                'repository' => 'datalogix/laravel-guardian-email-login',
            ],

            'laravel-guardian-invitations' => [
                'name' => 'Laravel Guardian Invitations',
                'description' => 'Invitations for Laravel Guardian: accounts made by the application, like an admin does, whose users choose the password from a link sent by e-mail.',
                'repository' => 'datalogix/laravel-guardian-invitations',
            ],

            'laravel-guardian-notifications' => [
                'name' => 'Laravel Guardian Notifications',
                'description' => 'Notifications for Laravel Guardian: the security events, sent to the user by e-mail or another way.',
                'repository' => 'datalogix/laravel-guardian-notifications',
            ],

            'laravel-guardian-oauth' => [
                'name' => 'Laravel Guardian OAuth',
                'description' => 'Social login for Laravel Guardian: log in and register with any Laravel Socialite provider, and a page to link or unlink them.',
                'repository' => 'datalogix/laravel-guardian-oauth',
            ],

            'laravel-guardian-passkeys' => [
                'name' => 'Laravel Guardian Passkeys',
                'description' => 'Passkeys for Laravel Guardian: users log in with the fingerprint, the face or the PIN of their device, or with a security key, instead of the password.',
                'repository' => 'datalogix/laravel-guardian-passkeys',
            ],

            'laravel-guardian-password-policy' => [
                'name' => 'Laravel Guardian Password Policy',
                'description' => 'Password policy for Laravel Guardian: forced password changes, expiring passwords, password history and breached password checks.',
                'repository' => 'datalogix/laravel-guardian-password-policy',
            ],

            'laravel-guardian-privacy' => [
                'name' => 'Laravel Guardian Privacy',
                'description' => 'Privacy pages for Laravel Guardian: the data export, the account deletion, the inactive accounts and the acceptance of your terms, for the LGPD and the GDPR.',
                'repository' => 'datalogix/laravel-guardian-privacy',
            ],

            'laravel-guardian-sessions' => [
                'name' => 'Laravel Guardian Sessions',
                'description' => 'Active sessions for Laravel Guardian: where users are logged in, and logging the other sessions out.',
                'repository' => 'datalogix/laravel-guardian-sessions',
            ],

            'laravel-guardian-two-factor' => [
                'name' => 'Laravel Guardian Two-Factor',
                'description' => 'A second factor for Laravel Guardian: authenticator app, e-mail or SMS codes, recovery codes and trusted devices.',
                'repository' => 'datalogix/laravel-guardian-two-factor',
            ],

        ],
    ],

];

// Each plugin becomes a product of its own, right after its parent, which keeps the list of their keys, and
// on its parent's domains.
return collect($products)->flatMap(function (array $product, string $package) use ($found) {
    $parent = [...$found($package), ...$product, 'plugins' => array_keys($product['plugins'] ?? [])];

    return [
        $package => $parent,
        ...collect($product['plugins'] ?? [])->map(fn (array $plugin, string $key) => [
            ...$found($key), 'icon' => $product['icon'] ?? null, ...$plugin,
            'domains' => $parent['domains'], 'parent' => $package, 'plugins' => [],
        ]),
    ];
})->all();
