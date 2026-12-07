# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

The TALLKit site (https://tallkit.on-forge.com/) documents and showcases `datalogix/tallkit`. It is a
Laravel 12 app (PHP 8.4, Livewire 4, Tailwind 4) that requires TALLKit `^1.1` from Packagist. The
package lives in its own repository (`datalogix/tallkit`) with its own `CLAUDE.md`: components
and their docs are changed there, never here. The components come from the installed release
(`vendor/datalogix/tallkit/`); the docs from the package's `main` branch where the component's
code is the installed release's, downloaded on each `composer install`/`update` (see Updating TALLKit).

## Goals

The site is where people decide to use TALLKit and learn how. Each change should serve one of these:

1. **Every component has a page.** Each `docs/<component>.md` of the package has a page in
   `resources/views/pages/`, listed in a category of `Showcase::CATEGORIES`. The guides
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
- **Component pages** are Livewire single-file components holding
  `<x-showcase.page slug="...">`. The page renders the doc's Usage examples itself: the
  text before the first `###` is the demo (its text under it), then one example per `###`, live
  when it needs nothing from the page and as code only otherwise (`ComponentDocs::isLive`: no
  outside variable or `$this`, no `wire:` other than `wire:key`, no `$wire`, no `'action' =>`
  item, no `confirm="..."`, no `App\` class, no whole document: `<tk:html>`, `<head>`, `<body>`).
- **The `<x-showcase.example>` written in a page are extras.** One titled as a doc example takes
  its place, keeps the doc's text and must show that same case working (its Livewire state in the
  page class, shown with `php="..."`): use it for the doc examples that are code only. The others
  come after the doc examples, for what the doc does not show (all the colors, sizes, long text,
  customization). Do not repeat a doc example as an extra; a variation worth documenting goes to
  the package's doc instead. Show one idea per extra, with realistic data, not "foo"/"lorem".
- **What a replacement may change** from the doc's code: a URL that would 404 on the site becomes
  an `#anchor` or a site route (`/fetchable-response`, `/chartjs-response`...); data from a model
  comes from a `with()` method returning objects (or the seeded `App\Models\User`); the
  `preview-class` (a live doc example puts its inline elements side by side and each block one on
  a row of its own, see `ComponentDocs::previewClass`; a chart or a page shell may need its own); a
  shortcut that clashes with the site's search (⌘K/Ctrl K). A replacement titled `Usage` becomes
  the demo; `:live="false"` shows a doc example as code only (one that cannot run here).
- **Doc examples share the page's Livewire component**: a field with `name="body"` binds itself to
  a `$body` property, and a `<tk:form>` without `wire:submit` calls `submit()`. Give the page's
  properties names the doc examples do not use, and never a property the name of a method.
- **A page whose doc has no Usage examples** shows its own examples, the first as the demo.
- **What is not code** (a value shown live, a reset button) goes between `{{-- demo --}}` and
  `{{-- /demo --}}`, so it renders but stays out of the copied code.
- **Never document here what belongs in the package.** A wrong or missing prop, slot or behavior is
  fixed in the package's `docs/` (or the component) and reaches the site with the next release.
  The site only adds examples and its own pages (home, components index, Blaze benchmark).
- **Use TALLKit components** for the site's own UI where one exists; plain Tailwind only for the
  site shell and layout (`resources/views/components/site/`, `.site-*` classes in `resources/css/app.css`).
- **A new page needs no route**: `routes/web.php` registers every view in `resources/views/pages/`,
  and `tests/Feature/PagesTest.php` and the visual test pick it up. Add the slug to a category, and
  to `PAGES_WITH_USERS` if it reads seeded users.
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

1. `composer update datalogix/tallkit`, then `npm run build` (the CSS imports
   `vendor/datalogix/tallkit/resources/css/tallkit.css` and `@source`s its views).
2. `composer test`, then the visual test on every page: check the flagged ones.
3. Check the replacements against the new docs: a replacement takes a doc example's place only
   while the titles match, so a renamed `###` turns it into an extra that repeats the case. Rename
   it, update it to the doc's new code, or remove it when the doc example now runs on its own.
4. For new or changed components, add or adjust their pages and examples; check the copy on the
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

## Conventions

- Commit messages in English, as a short natural description with no type prefix (no `feat:`, `fix:`, `docs:`...). Ex.: `Improvement home page`, `Update TALLKit to v1`.
- JS dependencies are installed with npm (`package-lock.json`).
