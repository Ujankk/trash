<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->longText('content');
            $table->jsonb('categories')->nullable();
            $table->jsonb('tags')->nullable();
            $table->text('featured_image_file')->nullable();
            $table->text('featured_image_url')->nullable();
            $table->string('meta_slug')->nullable();
            $table->string('meta_focus_keyphrase')->nullable();
            $table->longText('meta_description')->nullable();
            $table->boolean('is_locked')->default(0);
            $table->foreignUuid('user_id')->nullable()->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->uuid('keyword_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
