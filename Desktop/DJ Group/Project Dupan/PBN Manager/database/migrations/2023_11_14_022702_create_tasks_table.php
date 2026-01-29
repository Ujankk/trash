<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Kastanaz\Lutility\Enums\ProgressStatusEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('task');
            $table->smallInteger('status')->default(ProgressStatusEnum::Running->value);
            $table->jsonb('property');
            $table->string('model_type');
            $table->uuid('model_id');
            $table->foreignUuid('user_id')->nullable()->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('completed_at')->nullable();
            $table->jsonb('response')->nullable();
            $table->foreignUuid('observer_id')->nullable()->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->text('message')->nullable();
            $table->longText('callback')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
