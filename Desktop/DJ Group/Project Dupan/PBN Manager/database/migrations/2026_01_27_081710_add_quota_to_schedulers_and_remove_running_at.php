<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedulers', function (Blueprint $table) {
            // Hanya tambahkan quota jika kolom belum ada
            if (!Schema::hasColumn('schedulers', 'quota')) {
                $table->integer('quota')->nullable()->after('schedule_at');
            }
        });
        
        // Hanya drop running_at jika kolom tersebut ada
        if (Schema::hasColumn('schedulers', 'running_at')) {
            Schema::table('schedulers', function (Blueprint $table) {
                $table->dropColumn('running_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('schedulers', function (Blueprint $table) {
            if (Schema::hasColumn('schedulers', 'quota')) {
                $table->dropColumn('quota');
            }
        });
    }
};