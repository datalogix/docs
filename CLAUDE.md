# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

The docs site of the Datalogix packages (see Packages below). Its main part, the TALLKit site
(https://tallkit.on-forge.com/), documents and showcases `datalogix/tallkit`. It is a
Laravel 12 app (PHP 8.4, Livewire 4, Tailwind 4) that requires TALLKit `^1.1` from Packagist. The
package lives in its own repository (`datalogix/tallkit`) with its own `CLAUDE.md`: components
and their docs are changed there, never here. The components come from the installed release
(`vendor/datalogix/tallkit/`); the docs from the package's `main` branch where the component's
code is the installed release's, downloaded on each `composer install`/`update` (see Updating TALLKit).

## Goals

The site is where people decide to use TALLKit and learn how. Each change should serve one of these:

1. **Every component has a page.** Each `docs/<component>.md` of the package with a `## Usage` is a
   page (`/components/<slug>`), listed in a category of `Showcase::CATEGORIES`. The guides
   (introduction, installation, scripts, configuration, colors, shared props, JavaScript, PHP, HTML)
   are in `Showcase::GUIDES`.
2. **The examples are true.** Each example renders the real component and shows exactly the code
   that produced it; a reader can copy it into a Laravel app with TALLKit `^1.1` and get the same result.
3. **The docs are the source.** The examples of the Usage section, their text, the props, slots,
   events, prefixes and the guides come from the package's `docs/`, never retyped here. The site
   follows the docs of the package's `main` branch where the component's code is the installed
   release's, so a docs fix goes live on the next deploy and a doc of unreleased code waits for the
   release. The page only adds what a doc cannot show.
4. **Every page works in every mode.** Light, dark, mobile and RTL, with a clean console and
   Livewire examples that respond.
5. **It stays fast and simple.** Server-rendered Blade and Livewire, no extra JS framework, no new
   dependency without a clear need.

## Guidelines

- **Content in English**, as the package docs. The app forces the `en` locale.
- **Component pages are their doc** (`packages/tallkit/component`, `<x-showcase.page :$slug>`): the
  text before the first `###` of Usage is the demo (its text under it), then one example per `###`.
  An example runs when it needs nothing from the page (`ComponentDocs::isLive`: no outside variable
  or `$this`, no `wire:` other than `wire:key`, no `$wire`, no `'action' =>` item, no
  `confirm="..."`, no `App\` class, no whole document: `<tk:html>`, `<head>`, `<body>`), or when the
  doc gives its state in a ` ```php live ` block: the properties and methods of a Livewire component
  (`use` lines first) that the site runs the example in (`LiveExamples`, through
  `App\Support\LiveComponents`), its public properties listed under it. Otherwise it is code only,
  and a ` ```blade static ` block always is (an example that needs what the site lacks: a route, a
  feed). A link of an example doesn't leave the page, nor does a form without `wire:submit`. To
  make a code-only example run, give it a ` ```php live ` block in the package's doc (state that runs
  as written: arrays rather than models). Uploads in examples take files up to 1 MB
  (`AppServiceProvider`) and no example stores them.
- **No component has a page of its own**: an example belongs in the package's doc, with a
  ` ```php live ` block when it needs state. Each live block is a Livewire component of its own, so
  examples never share state.
- **What a doc example may change** from an app's code so it runs here: a URL that would 404 becomes
  an `#anchor` or a site route (`/fetchable-response`, `/api/orders/summary`...); data from a model
  comes from a `with()` method returning arrays (or the seeded `App\Models\User`); a shortcut that
  clashes with the site's search (⌘K/Ctrl K). The preview's layout is `ComponentDocs::previewClass`
  (inline elements side by side, each block on a row of its own, a page shell in a scrolling box).
- **Never document here what belongs in the package.** A wrong or missing prop, slot or behavior is
  fixed in the package's `docs/` (or the component) and reaches the site with the next release.
  The site only adds examples and its own pages (home, components index, Blaze benchmark).
- **Use TALLKit components** for the site's own UI where one exists; plain Tailwind only for the
  site shell and layout (`resources/views/components/site/`, `.site-*` classes in `resources/css/app.css`).
- **A new component needs no route**: `routes/packages/tallkit.php` registers every component of
  `Showcase::slugs()` (each doc with a `## Usage`), and `tests/Feature/Tallkit/PagesTest.php`
  and the visual test pick the pages up. Add the slug to a category.
- **The Blaze benchmark** (`resources/data/blaze-benchmark.json`) is regenerated with the package's
  `scripts/bench-blaze.php` when components change, not edited by hand.

## Commands

```bash
composer test                       # Pest: every page and guide renders, plus the support classes
vendor/bin/pint                     # PHP code style
npm run build                       # CSS and JS; run after changing classes in the views
composer update datalogix/tallkit   # takes a new TALLKit release
```

After a visual change, run the `visual-test` skill (`.claude/skills/visual-test/`) on the pages
involved (`VISUAL_ONLY=<page>`), and save its baseline again once the change is intended.

## Updating TALLKit

A release of any documented package (`datalogix/*`, within its constraint) comes as a Dependabot pull request
(`.github/dependabot.yml`, checked daily) that changes only `composer.lock`, and the CI
(`.github/workflows/datalogix.yml`, the tests layer of `datalogix/workflows`) runs `docs:pull` and `composer test` on
it. The deploy builds the CSS and downloads the docs by itself; the visual test and the checks below are still done
by hand, on the pull request's branch, before merging it. A major release needs these steps by hand, starting with
the constraint in `composer.json`.

1. `composer update datalogix/tallkit`, then `npm run build` (the CSS imports
   `vendor/datalogix/tallkit/resources/css/tallkit.css` and `@source`s its views).
2. `composer test`, then the visual test on every page: check the flagged ones.
3. For new components, add their slug to a category of `Showcase::CATEGORIES`; check the copy on the
   home page (component count, supported Laravel/Livewire/Tailwind versions).

A release that only changes docs needs `composer update datalogix/tallkit` and nothing else: the
parsed docs are cached per file version and parse again by themselves, and each live example is
compiled again when its code changes. Run `npm run build` when the docs bring Tailwind classes no
view uses yet (`resources/css/app.css` reads `vendor/datalogix/tallkit/docs/*.md` and
`storage/app/tallkit-docs/*.md`, so the deploy builds after `composer install`). The menu (titles and
summaries of every doc) is cached until a page or a doc is added or removed, or the docs are
downloaded again: `php artisan cache:clear` after editing a title in place.

`php artisan tallkit:docs` downloads `main` from GitHub and writes into `TALLKIT_DOCS_PATH`
(`storage/app/tallkit-docs` by default) the installed release's docs, each replaced by `main`'s when
that component's code (`resources/views/<slug>/` and `resources/js/components/<slug>.js`) is the
same in both; a guide has no such code, so it always comes from `main`. A component the release does
not have yet stays out, and the doc of a changed component waits for the next release. Composer runs
it after `install` and `update` (with `--soft`, which only warns when the download fails), so a docs
fix goes live on the next deploy without a release (`--ref=<branch or tag>` takes another one). It
never writes into another git repository, such as a TALLKit clone set in `TALLKIT_DOCS_PATH`. A
change in shared code (`src/`, a JS mixin) is not compared. Until the folder exists, the site reads
the installed release's docs.

To see unreleased docs locally, set `TALLKIT_DOCS_PATH=../tallkit/docs` in `.env` (a clone of
`datalogix/tallkit` next to this one, on the branch to preview): pages and guides read the docs from
there, while the components still come from the installed release, and saving a `.md` shows on the
next request. Classes only written there are not built: use them already in a view, or try the
change with the package installed from that clone. To try unreleased components, add `../tallkit`
as a `path` repository for the session and restore `composer.json`/`composer.lock` before
committing.

## Packages

The app is the docs site of every Datalogix package, TALLKit being one of them. `config/products.php`
lists them, each on its own domains (the package's name under datalogix.com.br first, `<package>.test`
for `herd link <package>`; TALLKit also keeps `tallkit.on-forge.com` and `tallkit-site.test`).
`routes/web.php` registers each package's routes under `Route::domain`: the file its entry names in
`routes` (TALLKit's showcase, `routes/packages/tallkit.php`; Laravel Datatable's home,
`routes/packages/laravel-datatable.php`, which requires `routes/docs.php` and replaces its `/` with a
live table, `home` in its entry pointing the brand link there), else `routes/docs.php`, its guides
(`/docs/<slug>` is the package's `<slug>.md`, at the root of its `docs/` or one subfolder down, found by name through `App\Support\DocFiles` (TALLKit's `components/` and `guides/` too), read by `ProductDocs`; `/` goes to its first page);
either is loaded once per domain with `$key` the package's key, so its routes carry no names. On a host
no package claims, each of a package's `paths` (`/datatable/...`, the old shared docs domain) redirects
301 to its own domain. Every guide, TALLKit's
included, is `site/product-guide` from `ProductDocs::guide()` (in a TALLKit guide, a ```` ```blade ```` block
with a ` ```php live ` block right under it runs as on a component page, laid out by `ComponentDocs::previewClass()`); a TALLKit link to a component's doc goes
to its component page. Any host no package
claims shows the page listing them all (`site/hub.blade.php`); `HUB_URL` makes the package switcher at
the top of every page link to it. The frame (`x-site.shell`, `x-site.docs`, `x-site.logo`) takes the
package of the request's host (`Products::current()`). Tests run on TALLKit's host (`APP_URL` in
`phpunit.xml`); another package's page is requested with its full URL.

- **A package's docs are the source.** Its menu is its `docs/README.md` (each `## ` a group, each
  `- [Label](slug.md): text` a page). TALLKit's guides too (the component docs are left out; the Blaze
  benchmark goes after `configuration`), and the site's own list (`Showcase::GUIDES`) only while the
  docs have no README. A page, its menu entry or a link is fixed in the package's `docs/`, never here.
  Links between its docs stay relative; a GitHub link to another package's doc goes to that package's
  site, on the same kind of host as the page (`.test` links to `.test`).
- **A package's docs follow its repository by themselves.** A GitHub webhook on each package's repository
  (push events, `application/json`, secret `GITHUB_WEBHOOK_SECRET`, at `<any package domain>/webhooks/github`)
  runs `docs:pull <package>` after answering, when the push is to the branch the site reads (its `ref`, `main`
  by default): `App\Http\Controllers\GithubWebhookController`, off while the secret is empty. The scheduler
  runs `docs:pull --soft` every hour for a missed call (`routes/console.php`), and a new release comes as a
  Dependabot pull request (Updating TALLKit). Parsed docs and menus are cached by file version, so new docs
  show on the next request; only Tailwind classes no view uses yet wait for the next deploy's build.
- `php artisan docs:pull` runs `tallkit:docs` (which takes `main`'s README.md as it is) and downloads
  each other package's `docs/` at its `ref` (`main` by default) into its folder
  (`storage/app/docs/<package>`); Composer runs it after `install`/`update`. `GITHUB_TOKEN` reads a
  private repository. Point a package's docs at a local clone
  (`LARAVEL_DATATABLE_DOCS_PATH=../laravel-datatable/docs`) to preview them; the command never writes
  into another git repository.
- **Each package keeps to its own folders**: `app/Packages/<Package>/` (its classes and service
  provider, listed in `bootstrap/providers.php`), `resources/views/packages/<package>/` (its pages
  and its `components/`), `routes/packages/<package>.php`
  and `tests/Feature/<Package>/`. What every package shares stays at the root: `app/Support/`
  (`Products`, `ProductDocs`, `ExampleCode`, `ShowsExampleState`), `resources/views/site/` and `components/site/` (the frame, the example box and its state, the list of
  packages, a package's guide) and `tests/Feature/Site/`. TALLKit's component pages are its demos;
  a package without demos (Guardian) has no folder at all.
- A new package is one entry in `config/products.php` (name, description, icon, repository, docs,
  domains, and `routes` or `paths` if it needs them), its domain on the server and the webhook on its
  repository: no route, view or test to add. Require it in `composer.json` only when the site runs its
  live examples (a `live` runner) or its components.
- **Live examples in a package's docs**: (TALLKit's are above, in Guidelines) a ` ```php live ` block shows as code, and runs when
  the package's entry names a runner (`live`, an `App\Support\LiveExamples`) that returns a Livewire
  component for it: in the same example box as TALLKit's (`x-site.example`, the preview over the
  runner's `code()`, the whole component), without the state panel TALLKit's examples have (a table's
  state is the table itself; ` ```php live collapsed ` folds the code behind its "Expand" button,
  `tests/Feature/LaravelDatatable/DocsExamplesTest.php` fails when a block of the real docs stops running). Laravel Datatable's (`app/Packages/LaravelDatatable/LiveExamples.php`) turns each
  block (its `use` lines and component methods) into a class in `storage/framework/live-examples`, its
  table kept out of the URL, on sample posts (`App\Models\Post` in the docs is
  `App\Packages\LaravelDatatable\Models\Post`, the `datatable_posts` table, put back every hour by
  `laravel-datatable:reset-posts`, so the scheduler must run). It needs `datalogix/laravel-datatable`
  (its views and classes are in Tailwind's `@source`) and `league/csv` for the export example; without
  the package the blocks stay code only, and a block that fails shows as code and is reported. The
  examples are rendered in the route, before the page (`ProductDocs::liveExamples`): a view that fails
  flushes Blade's state. Each example and the code under it take the whole column (`.site-prose-live`),
  so keep an example's table within about 850px. The blocks come from the package's repository and run
  here as code: only trusted repositories get a runner.

## Conventions

- Commits: Conventional Commits, in English. Ex.: `feat: add the Laravel Datatable docs`, `fix: keep the docs of a package without its archive`.
- JS dependencies are installed with npm (`package-lock.json`).
- Issues and pull requests: English
