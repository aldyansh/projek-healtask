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
        Schema::table('pengguna', function (Blueprint $table) {
            $table->boolean('pengingat_berdiri_aktif')->default(true)->after('target_aktivitas');
            $table->unsignedSmallInteger('interval_berdiri_menit')->default(60)->after('pengingat_berdiri_aktif');
            $table->boolean('pengingat_air_aktif')->default(true)->after('interval_berdiri_menit');
            $table->unsignedSmallInteger('interval_air_menit')->default(45)->after('pengingat_air_aktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn([
                'pengingat_berdiri_aktif',
                'interval_berdiri_menit',
                'pengingat_air_aktif',
                'interval_air_menit',
            ]);
        });
    }
};
