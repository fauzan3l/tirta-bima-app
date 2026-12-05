<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'foto')) {
                    $table->longText('foto')->nullable()->change();
                } else {
                    $table->longText('foto')->nullable()->after('kelompok');
                }
            });
        }

        if (Schema::hasTable('berita')) {
            Schema::table('berita', function (Blueprint $table) {
                if (Schema::hasColumn('berita', 'foto')) {
                    $table->longText('foto')->nullable()->change();
                } else {
                    $table->longText('foto')->nullable()->after('isi');
                }
            });
        }

        if (Schema::hasTable('data_atlet')) {
            Schema::table('data_atlet', function (Blueprint $table) {
                if (Schema::hasColumn('data_atlet', 'foto')) {
                    $table->longText('foto')->nullable()->change();
                } else {
                    $table->longText('foto')->nullable()->after('kelompok');
                }
            });
        }
    }

    public function down(): void
    {
        // Biarkan longText agar data foto yang sudah tersimpan tidak terpotong
    }
};
