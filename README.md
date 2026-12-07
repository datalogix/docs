# TALLKit site

The documentation and showcase site of [TALLKit](https://github.com/datalogix/tallkit), live at
**[tallkit.on-forge.com](https://tallkit.on-forge.com/)**: the guides, one page per component with
live examples and their code, and the Blaze benchmark.

It is a Laravel 12 app (PHP 8.4, Livewire 4, Tailwind 4) that requires `datalogix/tallkit` `^1.0`
from Packagist. The guides, each component's examples (the Usage section, rendered live) and its
reference are read from the package's `docs/`: those of its `main` branch where the component's
code is the installed release's (the release's otherwise), downloaded into
`storage/app/tallkit-docs` on each `composer install`/`update` (the installed release's, in
`vendor/datalogix/tallkit/docs/`, until then). Each component page adds only what a doc cannot show: the doc
examples that need Livewire state, made to work, and extra examples (all the colors, sizes...).

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed   # SQLite; the table, pagination and JSON pages list seeded users
npm install
npm run build
```

Then serve it with Laravel Herd (or `composer dev`, which runs the server, the queue, the logs and Vite).

## Commands

```bash
composer dev            # php artisan serve + queue + pail + vite
composer test           # Pest: every page and guide renders, plus the support classes
vendor/bin/pint         # PHP code style
npm run build           # builds the CSS and JS (run after changing classes in the views)
```

The visual test (`.claude/skills/visual-test`) screenshots every page in light, dark, mobile and RTL
and compares the shots with a saved baseline:

```bash
node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs
```

## Updating TALLKit

```bash
composer update datalogix/tallkit
npm run build
composer test
```

A docs change made in the package shows on the site after it is released and updated here, or on the
next `php artisan tallkit:docs`: it downloads `main` from GitHub and writes into
`storage/app/tallkit-docs` (`TALLKIT_DOCS_PATH`), which the site reads once it exists, the docs of
`main` whose component code is the installed release's, and the release's for the others. Composer
runs it after `install` and `update`, so each deploy takes those docs.

## Structure

| Path | What it holds |
| --- | --- |
| `resources/views/site/` | Home, components index, guide and Blaze benchmark pages |
| `resources/views/pages/<component>.blade.php` | One Livewire single-file component per component page, with its extra examples |
| `resources/views/components/showcase/` | `<x-showcase.page>`, `<x-showcase.example>` and the reference table |
| `app/Support/Showcase.php` | The site map: categories, guides and menu order |
| `app/Support/ComponentDocs.php` | Reads the package's `docs/` into the page examples, the reference and the guides |
| `app/Support/ExampleCode.php`, `BladeFormatter.php` | The code shown under each example |
| `resources/data/blaze-benchmark.json` | Data of the Blaze benchmark, written by the package's `scripts/bench-blaze.php` |

## License

[MIT](https://github.com/datalogix/tallkit/blob/main/LICENSE).
