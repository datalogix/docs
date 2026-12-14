<?php

namespace App\Packages\LaravelDatatable\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The sample posts of Laravel Datatable's live examples: `App\Models\Post` in its docs.
 *
 * @property bool $featured
 */
class Post extends Model
{
    protected $table = 'datatable_posts';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['featured' => 'boolean', 'rating' => 'integer', 'views' => 'integer', 'published_at' => 'datetime', 'payload' => 'array'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
