<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('schedulers', function (Blueprint $table) {
            // Tambahkan quota jika belum ada
            if (!Schema::hasColumn('schedulers', 'quota')) {
                $table->integer('quota')->nullable()->after('schedule_at');
            }
            
            // Tambahkan website_ids dulu
            $table->json('website_ids')->nullable()->after('quota');
        });
        
        // Migrate data dari website_id ke website_ids
        DB::statement('UPDATE schedulers SET website_ids = JSON_ARRAY(CAST(website_id AS CHAR)) WHERE website_id IS NOT NULL');
        
        Schema::table('schedulers', function (Blueprint $table) {
            // Hapus foreign key constraint
            $table->dropForeign(['website_id']);
            
            // Hapus kolom website_id setelah data di-migrate
            $table->dropColumn('website_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedulers', function (Blueprint $table) {
            // Kembalikan website_id
            $table->foreignUuid('website_id')->nullable()->after('name');
            
            // Migrate data kembali dari website_ids ke website_id (ambil yang pertama)
            DB::statement('UPDATE schedulers SET website_id = JSON_UNQUOTE(JSON_EXTRACT(website_ids, "$[0]")) WHERE website_ids IS NOT NULL');
            
            // Hapus website_ids
            $table->dropColumn('website_ids');
            
            // Tambahkan foreign key kembali
            $table->foreign('website_id')->references('id')->on('websites')->cascadeOnUpdate()->restrictOnDelete();
            
            // Hapus quota jika ada
            if (Schema::hasColumn('schedulers', 'quota')) {
                $table->dropColumn('quota');
            }
        });
    }
};
