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
        Schema::table('tugas', function (Blueprint $table) {
            $table->unsignedInteger('rekomendasi_id')->nullable()->after('user_id');
            $table->foreign('rekomendasi_id', 'fk_tugas_rekomendasi')->references('id')->on('rekomendasi')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropForeign('fk_tugas_rekomendasi');
            $table->dropColumn('rekomendasi_id');
        });
    }
};
