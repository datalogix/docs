# Datalogix docs

The documentation site of the Datalogix packages, each on its own domain: [TALLKit](https://github.com/datalogix/tallkit)
at **[tallkit.datalogix.com.br](https://tallkit.datalogix.com.br/)** (the guides, one page per component with live
examples and their code, and the Blaze benchmark), [Laravel Datatable](https://github.com/datalogix/laravel-datatable)
at **laravel-datatable.datalogix.com.br**, and the page listing them all on any other host.

It is a Laravel 12 app (PHP 8.4, Livewire 4, Tailwind 4). Every page comes from the package's `docs/` folder: its
`README.md` is the menu, each `.md` a page, and the ` ```php live ` blocks run as live examples. `config/products.php`
lists the packages; adding one is one entry there, its domain and a webhook on its repository.

## Setup

```bash
composer install            # also downloads every package's docs (php artisan docs:pull)
cp .env.example .env
php artisan key:generate
php artisan migrate --seed  # SQLite: the seeded users and the sample posts of the live examples
npm install
npm run build
```

Then serve it with Laravel Herd (`herd link <package>` for each package's `.test` domain) or `composer dev`, which
runs the server, the queue, the logs and Vite. The scheduler (`php artisan schedule:work` locally) pulls the docs
every hour and resets the sample posts.

## Commands

```bash
composer dev              # php artisan serve + queue + pail + vite
composer test             # Pest: every page and guide renders, plus the support classes
vendor/bin/pint           # PHP code style
npm run build             # builds the CSS and JS (run after changing classes in the views)
php artisan docs:pull     # downloads every package's docs (or one: docs:pull laravel-datatable)
```

The visual test (`.claude/skills/visual-test`) screenshots every TALLKit page in light, dark, mobile and RTL and
compares the shots with a saved baseline:

```bash
node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs
```

## Keeping the docs up to date

- **A docs change** pushed to a package's `main` shows within seconds: a GitHub webhook on its repository (push
  events, `application/json`, secret `GITHUB_WEBHOOK_SECRET`) at `https://<any package domain>/webhooks/github`
  pulls that package's docs. The scheduler pulls them all every hour, in case a call was missed.
- **A release** of a `datalogix/*` package comes as a Dependabot pull request that updates `composer.lock`; the CI
  runs the tests on it, and the merge deploys it.
- To preview unreleased docs, point a package at a local clone in `.env` (`TALLKIT_DOCS_PATH=../tallkit/docs`,
  `LARAVEL_DATATABLE_DOCS_PATH=../laravel-datatable/docs`).

## Structure

| Path | What it holds |
| --- | --- |
| `config/products.php` | The documented packages, their repositories, docs folders and domains |
| `app/Support/` | Shared by every package: `Products`, `ProductDocs` (menu and guides from `docs/`), `DocFiles`, the live examples and the code under them |
| `app/Console/Commands/DocsPullCommand.php`, `app/Http/Controllers/GithubWebhookController.php` | Download the docs, on deploy, every hour and on each push |
| `resources/views/site/`, `resources/views/components/site/` | The frame, the example box, the page listing every package and a package's guide |
| `app/Packages/<Package>/`, `resources/views/packages/<package>/`, `routes/packages/<package>.php`, `tests/Feature/<Package>/` | What a package needs beyond its guides: TALLKit's showcase (component pages, home, Blaze benchmark), Laravel Datatable's home and sample posts |
| `resources/data/blaze-benchmark.json` | Data of the Blaze benchmark, written by TALLKit's `scripts/bench-blaze.php` |

## License

[MIT](https://github.com/datalogix/tallkit/blob/main/LICENSE).
