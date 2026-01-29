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
        Schema::create('temp_themes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug');
            $table->string('version')->nullable();
            $table->string('preview_url')->nullable();
            $table->jsonb('author')->nullable();
            $table->string('screenshot_url')->nullable();
            $table->integer('rating')->nullable();
            $table->integer('num_ratings')->nullable();
            $table->string('homepage')->nullable();
            $table->longText('description')->nullable();
            $table->string('template')->nullable();
            $table->jsonb('parent')->nullable();
            $table->string('requires')->nullable();
            $table->string('requires_php')->nullable();
            $table->boolean('is_commercial')->nullable();
            $table->string('external_support_url')->nullable();
            $table->boolean('is_community')->nullable();
            $table->string('external_repository_url')->nullable();
            $table->string('download_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_themes');
    }
};
