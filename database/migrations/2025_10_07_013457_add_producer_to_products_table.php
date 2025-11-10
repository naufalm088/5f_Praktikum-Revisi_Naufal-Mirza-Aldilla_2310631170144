<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Cek dulu apakah kolom 'producer' belum ada
            if (!Schema::hasColumn('products', 'producer')) {
                $table->string('producer')->after('qty');
            }
        });
    }

    /**
     * Batalkan migration (rollback).
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Cek dulu apakah kolom 'producer' ada sebelum dihapus
            if (Schema::hasColumn('products', 'producer')) {
                $table->dropColumn('producer');
            }
        });
    }
};
