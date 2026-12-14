# Laravel Datatable

The rules of this package only; the ones of the whole app, live examples included, are in the
`CLAUDE.md` at the root. Paths are from the root of the app.

- **Home**: `routes/packages/laravel-datatable.php` requires `routes/docs.php` and replaces its `/` with
  a live table.
- **Live examples**: a ` ```php live ` block holds the `use` lines and methods of a Livewire component.
  `app/Packages/LaravelDatatable/LiveExamples.php` makes it a class in `storage/framework/live-examples`
  and keeps its table out of the URL. ` ```php live collapsed ` folds the code under the table behind its
  "Expand" button.
- **Sample posts**: `App\Models\Post` in the docs is `App\Packages\LaravelDatatable\Models\Post` here, the
  `datatable_posts` table. Visitors change them, so `laravel-datatable:reset-posts` puts them back every
  hour: the scheduler must run.
- **Width**: an example takes the whole column (`.site-prose-live`); keep its table within about 850px.
- **Failures**: a block that fails shows as code and is reported. They are rendered in the route, before
  the page (`ProductDocs::liveExamples`), since a view that fails flushes Blade's state.
  `tests/Feature/LaravelDatatable/DocsExamplesTest.php` fails when a block of the real docs stops running.
- **Dependencies**: `datalogix/laravel-datatable` (its views and classes are in Tailwind's `@source`) and
  `league/csv`, for the export example.
