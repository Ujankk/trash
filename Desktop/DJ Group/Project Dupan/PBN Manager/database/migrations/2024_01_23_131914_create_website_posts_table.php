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
        Schema::create('website_posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('post_id');
            $table->string('post_author');
            $table->text('post_title');
            $table->text('post_excerpt');
            $table->dateTime('post_date')->nullable();
            $table->longText('post_content')->nullable();
            $table->string('post_status');
            $table->text('post_name');
            $table->string('comment_status');
            $table->integer('comment_count');
            $table->jsonb('categories');
            $table->jsonb('tags');
            $table->foreignUuid('website_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('meta_description')->nullable();
            $table->text('meta_focus_keyphrase')->nullable();
            $table->text('featured_image_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_posts');
    }
};
