# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

One Laravel 12 app (PHP 8.4, Livewire 4, Tailwind 4) that serves the documentation of every Datalogix
package, each on its own subdomain (`https://<package>.datalogix.com.br`) and also under its name on any
other host (`https://datalogix.com.br/<package>`). The docs are written in the
`docs/` folder of each package's repository and downloaded here. `README.md` has the step by step to
add a package.

## Goals

1. **The docs are the source.** Pages, menus and examples come from the package's `docs/`, never
   retyped here. A wrong page, menu entry or link is fixed in the package's repository.
2. **A new package is configuration.** One entry in `config/products.php`, its subdomain on the server
   and a webhook on its repository: no route, view or test to add.
3. **The examples are true.** A live example runs the real package and shows exactly the code that
   produced it.
4. **Every page works in every mode.** Light, dark, mobile and RTL, with a clean console and
   Livewire examples that respond.
5. **It stays fast and simple.** Server-rendered Blade and Livewire, no extra JS framework, no new
   dependency without a clear need.

## Guidelines

- **Content in English**, as the package docs. The app forces the `en` locale.
- **Use TALLKit components** for the site's own UI where one exists; plain Tailwind only for the
  site shell and layout (`resources/views/components/site/`, `.site-*` classes in `resources/css/app.css`).
- **Shared code names no package**: nothing in `app/Support/`, `app/Livewire/` or `components/site/` uses
  `App\Packages\...`. What only one package needs goes in its own folders, reached through its `Site`.

## Commands

```bash
composer test                  # Pest: every page and guide renders, plus the support classes
vendor/bin/pint                # PHP code style
npm run build                  # CSS and JS; run after changing classes in the views
php artisan docs:pull          # downloads every package's docs (or one: docs:pull <package>)
```

After a visual change, look at the pages involved in the browser. How TALLKit's components look is
checked in its own repository, before a release, with the `visual-test` skill there.

## Architecture

- **Packages**: `config/products.php` lists them: `name`, `description`, `icon`, `repository`
  and, when needed, `ref` (the branch to read, `main` by default) and `paths`.
  Found by the package's name, set there only to replace it: its domains, its docs folder
  (`storage/app/docs/<package>`), its routes (`routes/packages/<package>.php`), the runner of its live
  examples (`App\Packages\<Package>\LiveExamples`) and its site (`App\Packages\<Package>\Site`), each when
  it exists. The domains are
  `<package>.datalogix.com.br` (the public one, first), `<package>.localhost` (`composer dev`, port 8000)
  and `<package>.test` (`herd link <package>`); a `domains` list
  in its entry replaces them all.
- **Plugins**: a package's `plugins` are set like packages but have no address of their own: each is on
  its parent's site, at `/plugin/<name>` (its key without the parent's: `laravel-guardian-account` is
  `laravel-guardian.datalogix.com.br/plugin/account`, `Products::path()`), listed under its parent and in
  its sitemap.
- **Site** (`App\Support\Site`, from `Products::site()`): what a package's site is made of (menu, logo, top
  links, home, search labels, the page and anchors of a doc), by default its guides. A package that differs
  extends it in its folder and replaces only those methods. Shared code asks the site, never which package
  it is: a new difference is a new method there, with the default of every package.
- **Routes**: `routes/web.php` registers each package's routes under `Route::domain`: its
  `routes/packages/<package>.php`, else `routes/docs.php`, its guides. Either is loaded once per domain with `$key` the
  package's key and `$base` what its paths start with, so its routes carry no names. The package
  switcher links to each package's domain (`Products::domainUrl()`) and to the list (`Products::listUrl()`): `APP_URL` on a package's domain, `/` under `/<package>`.
- **Two addresses**: on a host no package claims, `/` lists every package (`site/hub.blade.php`), each linking to its own domain
  (`Products::domainUrl()`), and the same
  route files answer under `/<package>`, each of its `paths` redirecting 301 there; on a package's domain,
  `/<package>` goes to that package's domain (`RedirectToPackageDomain`). Every link of a site is made with
  `Site::href('/docs/x')`, which adds the prefix (`Products::base()`), never written as a fixed path; what
  keeps links in a cache has the base in its key. What the live examples fetch is at a fixed address on every
  host (`routes/packages/<package>-examples.php`, loaded by the package's service provider).
- **Pages**: `/docs/<slug>` is the package's `<slug>.md`, at the root of its `docs/` or one subfolder down,
  found by name (`App\Support\DocFiles`), read by `ProductDocs::guide()`, turned into HTML by `App\Support\Markdown` and shown by
  `site/product-guide`. `/` goes to the first page, unless the package has routes of its own.
- **Every page** has a canonical link on the package's public domain (its first), on both addresses, and, when it comes from a
  doc, an "Edit this page" link to its file on GitHub. `/sitemap.xml` lists the pages of the package.
- **Search** (⌘K, `App\Livewire\SiteSearch`): the menu while it is empty, then the sections of the package's
  docs holding every word typed (`App\Support\DocSearch`, an index of the Markdown files cached by their
  version).
- **Menu**: the package's `docs/README.md`, each `## ` a group, each `- [Label](slug.md): text` a page.
  Without it, every doc A-Z.
- **Links**: between a package's docs they stay relative; a GitHub link to another package's doc goes to
  that package's site, on the same kind of host as the page (`.test` links to `.test`, `/<package>` to
  `/<package>`).
- **Frame**: `x-site.shell`, `x-site.docs` and `x-site.logo` take the package of the page
  (`Products::current()`: the one of the host, else of the path).
- **Live examples**: a ` ```php live ` block of a guide shows as code, and runs when the package has
  a runner (`App\Packages\<Package>\LiveExamples`, an `App\Support\LiveExamples`) that returns a Livewire component for it. The
  blocks come from the package's repository and run here as code: only trusted repositories get a
  runner. The package is required in `composer.json` only when the site runs its examples or components.
- **Folders**: what every package shares stays at the root: `app/Support/`, `resources/views/site/`,
  `resources/views/components/site/` and `tests/Feature/Site/`. A package that needs more than its guides
  has its own: `app/Packages/<Package>/` (its classes and service provider, listed in
  `bootstrap/providers.php`), `resources/views/packages/<package>/`, `routes/packages/<package>.php` and
  `tests/Feature/<Package>/`. Its own rules are in `app/Packages/<Package>/CLAUDE.md`: read it
  before changing any of these folders or the package's docs.
- **Tests** run on the host of `APP_URL` in `phpunit.xml`; another package's page is requested with its
  full URL.

## Keeping the docs up to date

- **A push** to the branch the site reads calls the GitHub webhook of the package's repository (push
  events, `application/json`, secret `GITHUB_WEBHOOK_SECRET`, at `<any package domain>/webhooks/github`),
  which runs `docs:pull <package>` after answering (`App\Http\Controllers\GithubWebhookController`, off
  while the secret is empty). The scheduler runs `docs:pull --soft` every hour for a missed call
  (`routes/console.php`), and Composer after `install`/`update`.
- **Cache** (`App\Support\Markdown::remember()`): parsed docs and menus are cached by file version, so new docs show on the next request; only
  Tailwind classes no view uses yet wait for the next deploy's build.
- **Private repositories** are read with `GITHUB_TOKEN`.
- **Local preview**: `<PACKAGE>_DOCS_PATH=../<package>/docs` in `.env` reads a local clone. `docs:pull` never writes into another git repository.
- **Releases** of the packages required in `composer.json` come as Dependabot pull requests
  (`.github/dependabot.yml`, checked daily) that change only `composer.lock`; the CI
  (`.github/workflows/datalogix.yml`) runs `docs:pull` and `composer test` on them, and the deploy builds
  the CSS and downloads the docs.

## Conventions

- Commits: Conventional Commits, in English. Ex.: `feat: add the docs of a package`, `fix: keep the docs when a download fails`.
- JS dependencies are installed with npm (`package-lock.json`).
- Issues and pull requests: English
