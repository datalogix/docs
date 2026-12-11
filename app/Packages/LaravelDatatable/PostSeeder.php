<?php

namespace App\Packages\LaravelDatatable;

use App\Models\User;
use App\Packages\LaravelDatatable\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The sample posts, the same on every run (a fixed seed, without Faker, which production doesn't
 * install): the live examples change them (a switch, an action), so `laravel-datatable:reset-posts`
 * puts them back every hour. Their authors are the first users, made here when there are none.
 */
class PostSeeder extends Seeder
{
    public const COUNT = 60;

    protected const AUTHORS = [
        'Ana Souza', 'Bruno Lima', 'Carla Mendes', 'Diego Rocha', 'Elisa Martins', 'Felipe Costa',
        'Gabriela Alves', 'Henrique Dias', 'Isabela Ramos', 'João Pereira', 'Larissa Gomes', 'Marcos Nunes',
    ];

    protected const SUBJECTS = [
        'Livewire', 'Tailwind', 'Laravel queues', 'Blade components', 'Eloquent', 'Alpine.js', 'testing with Pest',
        'server-driven tables', 'CSV imports', 'dark mode', 'form validation', 'API resources', 'caching',
        'database indexes', 'deployments', 'accessibility', 'search', 'pagination', 'file uploads', 'policies',
    ];

    protected const FORMATS = [
        'Getting started with %s', 'A practical guide to %s', '%s in five minutes', 'What I learned about %s',
        'Common mistakes with %s', 'Scaling %s', '%s, step by step', 'Why we moved to %s', 'Testing %s',
        'Ten tips for %s',
    ];

    protected const STATUSES = ['draft', 'published', 'published', 'published', 'archived'];

    /**
     * Label colors (ColorColumn), the authors' countries (FlagColumn), the attachments' extensions (FileColumn),
     * keyboard shortcuts (KbdColumn) and snippets (CodeColumn) the posts pick from.
     */
    protected const COLORS = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#3b82f6', '#8b5cf6', '#ec4899'];

    protected const COUNTRIES = ['br', 'pt', 'us', 'gb', 'de', 'fr', 'es', 'it', 'jp', 'ca', 'ar', 'mx'];

    protected const EXTENSIONS = ['pdf', 'docx', 'xlsx', 'zip', 'md'];

    protected const SHORTCUTS = ['mod.k', 'mod.s', 'mod.shift.p', 'alt.n', 'mod.enter', 'shift.?'];

    protected const SNIPPETS = [
        'php artisan make:livewire PostTable',
        'composer require datalogix/laravel-datatable',
        'Post::query()->where(\'status\', \'published\')->latest()->paginate(5);',
        'php artisan queue:work --queue=exports',
        'npm run build',
        '$posts->each->update([\'featured\' => true]);',
    ];

    public function run(): void
    {
        mt_srand(2026);

        $authors = User::query()->orderBy('id')->limit(count(self::AUTHORS))->pluck('id');

        if ($authors->isEmpty()) {
            $authors = collect(self::AUTHORS)->map(fn (string $name) => User::query()->create([
                'name' => $name,
                'email' => Str::slug($name, '.').'@example.com',
                'password' => Str::random(40),
            ])->id);
        }

        Post::query()->delete();

        foreach (range(1, self::COUNT) as $i) {
            $status = self::STATUSES[mt_rand(0, count(self::STATUSES) - 1)];

            Post::query()->create([
                'user_id' => $authors[$i % $authors->count()],
                'title' => Str::ucfirst(sprintf(self::FORMATS[mt_rand(0, count(self::FORMATS) - 1)], self::SUBJECTS[mt_rand(0, count(self::SUBJECTS) - 1)])),
                'status' => $status,
                'rating' => mt_rand(1, 5),
                'views' => $status === 'draft' ? 0 : mt_rand(20, 9000),
                'featured' => mt_rand(1, 4) === 1,
                'published_at' => $status === 'draft' ? null : now()->subMinutes(mt_rand(30, 60 * 24 * 365)),
                'color' => $color = self::COLORS[mt_rand(0, count(self::COLORS) - 1)],
                'country' => self::COUNTRIES[$i % count(self::COUNTRIES)],
                // An inline SVG (a data: URL), so the cover needs no file nor a request to another site.
                'cover' => 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" rx="6" fill="'.$color.'"/><text x="20" y="26" font-family="sans-serif" font-size="16" font-weight="600" fill="#fff" text-anchor="middle">'.$i.'</text></svg>'),
                'attachment' => 'attachments/post-'.$i.'.'.self::EXTENSIONS[mt_rand(0, count(self::EXTENSIONS) - 1)],
                'payload' => ['words' => $words = mt_rand(300, 3000), 'minutes' => (int) ceil($words / 230), 'tags' => mt_rand(1, 5)],
                'shortcut' => self::SHORTCUTS[mt_rand(0, count(self::SHORTCUTS) - 1)],
                'snippet' => self::SNIPPETS[mt_rand(0, count(self::SNIPPETS) - 1)],
            ]);
        }

        mt_srand();
    }
}
