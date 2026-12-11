<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// What the column types of Laravel Datatable's docs show beyond a post's own fields: a label color, the
// author's country, a cover image, an attachment, reading stats as JSON, a keyboard shortcut and a snippet.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datatable_posts', function (Blueprint $table) {
            $table->string('color')->nullable();
            $table->string('country', 2)->nullable();
            $table->text('cover')->nullable();
            $table->string('attachment')->nullable();
            $table->json('payload')->nullable();
            $table->string('shortcut')->nullable();
            $table->string('snippet')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('datatable_posts', function (Blueprint $table) {
            $table->dropColumn(['color', 'country', 'cover', 'attachment', 'payload', 'shortcut', 'snippet']);
        });
    }
};
