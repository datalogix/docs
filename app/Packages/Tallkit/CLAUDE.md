# TALLKit

The rules of this package only; the ones of the whole app are in the `CLAUDE.md` at the root.
Paths are from the root of the app.

- The components come from the installed release (`vendor/datalogix/tallkit/`) and are changed in the
  package's repository, never here. Its docs are downloaded by `docs:pull`, as every package's.
- **What differs from the other packages** is in `Site`: the menu and pages of `Showcase`, the logo
  (`<x-showcase.logo>`), the links to component pages and the examples with a Blade view.
- **Every component has a page.** Each `docs/<component>.md` of the package with a `## Usage` is a
  page (`/components/<slug>`), listed in a category of `Showcase::CATEGORIES`. The guides
  (introduction, installation, scripts, configuration, colors, shared props, JavaScript, PHP, HTML)
  are in `Showcase::GUIDES`.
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
- **A new component needs no route**: `routes/packages/tallkit.php` registers every component of
  `Showcase::slugs()` (each doc with a `## Usage`), and `tests/Feature/Tallkit/PagesTest.php`
  picks the pages up. Add the slug to a category.
- **The Blaze benchmark** (`resources/data/blaze-benchmark.json`) is regenerated with the package's
  `scripts/bench-blaze.php` when components change, not edited by hand.
- **Its guides** are in the menu of its `docs/README.md` (the component docs are left out, the Blaze
  benchmark goes after `configuration`); `Showcase::GUIDES` only while the docs have no README. In a
  guide, a ` ```blade ` block with a ` ```php live ` block right under it runs as on a component page. A
  link to a component's doc goes to its component page.

## Updating TALLKit

A major release starts with the constraint in `composer.json`.

1. `composer update datalogix/tallkit`, then `npm run build` (the CSS imports
   `vendor/datalogix/tallkit/resources/css/tallkit.css` and `@source`s its views).
2. `composer test`, then look at the pages of the components the release changed.
3. For new components, add their slug to a category of `Showcase::CATEGORIES`; check the copy on the
   home page (component count, supported Laravel/Livewire/Tailwind versions).

A release that only changes docs needs `composer update datalogix/tallkit` and nothing else: the
parsed docs are cached per file version and parse again by themselves, and each live example is
compiled again when its code changes. Run `npm run build` when the docs bring Tailwind classes no
view uses yet (`resources/css/app.css` reads `vendor/datalogix/tallkit/docs/` and
`storage/app/docs/tallkit/`, so the deploy builds after `composer install`). The menu (titles and
summaries of every doc) is cached until a doc is added or removed, or the docs are
downloaded again: `php artisan cache:clear` after editing a title in place.

`php artisan docs:pull tallkit` downloads `main` from GitHub and writes into `TALLKIT_DOCS_PATH`
(`storage/app/docs/tallkit` by default) the installed release's docs, each replaced by `main`'s when
that component's code (`resources/views/<slug>/` and `resources/js/components/<slug>.js`) is the
same in both (`Showcase::CODE`); a guide has no such code, so it always comes from `main`. A component the release does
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
