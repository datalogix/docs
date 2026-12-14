# Datalogix docs

One Laravel app that serves the documentation of every Datalogix package, each on its own subdomain:

```
https://<package>.datalogix.com.br
```

The documentation is not written here. Each package keeps it in the `docs/` folder of its own repository, as Markdown
files. This app downloads that folder and turns it into a site, with a menu, page navigation and a switcher between
packages.

| In the package's repository | On the site |
| --- | --- |
| `docs/README.md` | The menu |
| `docs/installation.md` | `https://<package>.datalogix.com.br/docs/installation` |

So to fix a page, edit it in the package's repository.

## Adding a new documentation

The steps below use a package called `my-package`. No route or view is needed.

### 1. Write the docs in the package's repository

Create a `docs/` folder with one Markdown file per page. Pages can be in subfolders, one level deep:

```
docs/
├── README.md
├── introduction.md
└── usage/
    └── configuration.md
```

The file name is the page's address, and the subfolder is not part of it: `docs/usage/configuration.md` is
`/docs/configuration`. So don't repeat a file name in two folders.

### 2. Create the menu

`docs/README.md` is the menu. Each `##` is a group and each item of the list is a page:

```markdown
# Documentation

## Getting started

- [Introduction](introduction.md): what the package does

## Usage

- [Configuration](usage/configuration.md): every option and its default
```

The first page of the menu is the one that opens at the root of the subdomain. Push the docs to the `main` branch.

### 3. Register the package in this app

Add an entry to `config/products.php`. Its key is the package's name and also the subdomain:

```php
'my-package' => [
    'name' => 'My Package',
    'description' => 'What the package does, in one sentence.',
    'icon' => 'mdi:package-variant',
    'repository' => 'datalogix/my-package',
],
```

Its addresses come from that name: `my-package.datalogix.com.br`, in production, and `my-package.localhost`, on your
machine. To use other addresses, add a `domains` list to the entry: it replaces them all.

### 4. Check it on your machine

```bash
php artisan docs:pull my-package  # downloads its docs
composer dev                      # starts the app
```

Then open `http://my-package.localhost:8000`.

If the repository is private, set a `GITHUB_TOKEN` that can read it in `.env`, here and in production.

### 5. Put the subdomain online

1. Create the DNS record of `my-package.datalogix.com.br`, pointing to the server of this app.
2. Add the subdomain to the site on the server, with an HTTPS certificate.
3. Deploy this app with the new entry.

Every subdomain is served by this same app, which picks the package by the address of the request.

### 6. Update it on every push

In the package's repository, on GitHub, go to **Settings > Webhooks > Add webhook**:

| Field | Value |
| --- | --- |
| Payload URL | `https://my-package.datalogix.com.br/webhooks/github` |
| Content type | `application/json` |
| Secret | The `GITHUB_WEBHOOK_SECRET` of the production `.env` |
| Events | Just the push event |

From then on, a push to `main` updates the site, with no deploy. The scheduler also downloads the docs every hour, in
case a webhook call is missed.

## Running the app

Requires PHP 8.4, Composer and Node.

```bash
cp .env.example .env
composer install            # also downloads the docs
php artisan key:generate
php artisan migrate --seed  # SQLite
npm install
npm run build
composer dev
```

Each package is at `http://<package>.localhost:8000`, and `http://localhost:8000` lists all of them. Browsers resolve
`.localhost` by themselves, so there is nothing to configure.

If you use [Laravel Herd](https://herd.laravel.com), `herd link <package>` also serves it at `http://<package>.test`.

### Previewing docs before pushing

Point the package to a local clone in `.env`. A saved file shows on the next request:

```bash
MY_PACKAGE_DOCS_PATH=../my-package/docs
```

### Commands

| Command | What it does |
| --- | --- |
| `composer dev` | Runs the server, queue, logs and Vite |
| `composer test` | Runs the tests |
| `vendor/bin/pint` | Formats the PHP code |
| `npm run build` | Builds the CSS and JS |
| `php artisan docs:pull` | Downloads the docs of every package, or of one: `docs:pull <package>` |
| `php artisan schedule:work` | Runs the scheduled tasks, such as the hourly docs pull |

### Database in production

The live examples list sample data from the database, which also holds the sessions, the cache and the queue by default.
SQLite is enough.

1. In `.env`, set `DB_DATABASE` to a file outside the release folder, so a deploy does not replace it, and create it
   empty:

   ```bash
   DB_CONNECTION=sqlite
   DB_DATABASE=/path/kept/between/deploys/database.sqlite
   ```

2. Add to the deploy script, after `composer install`:

   ```bash
   php artisan migrate --force
   php artisan laravel-datatable:reset-posts  # the sample posts, and their authors when there are no users
   ```

3. Run the scheduler every minute with cron. Visitors change the sample posts, and it puts them back every hour:

   ```bash
   * * * * * cd /path/to/the/app && php artisan schedule:run >> /dev/null 2>&1
   ```

Do not run `db:seed` or `migrate --seed` in production: they create fake users with Faker, a development dependency.

The architecture and the conventions are in [CLAUDE.md](CLAUDE.md).

## License

[MIT](LICENSE)
