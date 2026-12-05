<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('berita') && !Schema::hasColumn('berita', 'foto')) {
            Schema::table('berita', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('isi');
            });
        }

        if (Schema::hasTable('data_atlet') && !Schema::hasColumn('data_atlet', 'foto')) {
            Schema::table('data_atlet', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('kelompok');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('berita') && Schema::hasColumn('berita', 'foto')) {
            Schema::table('berita', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasTable('data_atlet') && Schema::hasColumn('data_atlet', 'foto')) {
            Schema::table('data_atlet', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
