<?php

use App\Enums\SchedulerStatusEnum;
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
        Schema::create('schedulers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->foreignUuid('website_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUuid('post_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->boolean('delete_after')->default(0);
            $table->string('post_status');
            $table->dateTime('schedule_at');
            $table->smallInteger('status')->default(SchedulerStatusEnum::IDLE->value);
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedulers');
    }
};
