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
        Schema::create('temp_plugins', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug');
            $table->string('version')->nullable();
            $table->text('author')->nullable();
            $table->text('author_profile')->nullable();
            $table->string('requires')->nullable();
            $table->string('tested')->nullable();
            $table->string('requires_php')->nullable();
            $table->jsonb('requires_plugins')->nullable();
            $table->integer('rating')->nullable();
            $table->jsonb('ratings')->nullable();
            $table->integer('num_ratings')->nullable();
            $table->integer('support_threads')->nullable();
            $table->integer('support_threads_resolved')->nullable();
            $table->integer('active_installs')->nullable();
            $table->integer('downloaded')->nullable();
            $table->string('last_updated')->nullable();
            $table->string('added')->nullable();
            $table->text('homepage')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->jsonb('tags')->nullable();
            $table->text('donate_link')->nullable();
            $table->jsonb('icons')->nullable();
            $table->text('download_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_plugins');
    }
};
