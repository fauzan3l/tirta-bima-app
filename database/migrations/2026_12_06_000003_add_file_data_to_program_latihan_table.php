<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('program_latihan')) {
            Schema::table('program_latihan', function (Blueprint $table) {
                if (!Schema::hasColumn('program_latihan', 'file_mime')) {
                    $table->string('file_mime', 100)->nullable()->after('file_name');
                }
                if (!Schema::hasColumn('program_latihan', 'file_data')) {
                    $table->longText('file_data')->nullable()->after('file_mime');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('program_latihan')) {
            Schema::table('program_latihan', function (Blueprint $table) {
                if (Schema::hasColumn('program_latihan', 'file_data')) {
                    $table->dropColumn('file_data');
                }
                if (Schema::hasColumn('program_latihan', 'file_mime')) {
                    $table->dropColumn('file_mime');
                }
            });
        }
    }
};
