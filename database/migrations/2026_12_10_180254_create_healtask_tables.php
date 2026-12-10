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
        Schema::create('rekomendasi', function (Blueprint $table) {
            $table->increments('id');
            $table->string('judul', 100);
            $table->string('deskripsi', 255);
            $table->enum('jenis', ['aktivitas', 'air', 'istirahat'])->default('aktivitas');
            $table->unsignedSmallInteger('durasi_menit')->default(0);
            $table->string('ikon', 16)->default('✨');
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('nama_tugas', 150);
            $table->text('deskripsi')->nullable();
            $table->date('deadline');
            $table->time('waktu')->nullable();
            $table->enum('prioritas', ['Tinggi', 'Sedang', 'Rendah'])->default('Sedang');
            $table->boolean('selesai')->default(false);
            $table->dateTime('selesai_pada')->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->index(['user_id', 'deadline'], 'idx_user_deadline');
            $table->foreign('user_id', 'fk_tugas_user')->references('id')->on('pengguna')->cascadeOnDelete();
        });

        Schema::create('log_kesehatan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->date('tanggal');
            $table->unsignedTinyInteger('gelas_air')->default(0);
            $table->unsignedSmallInteger('menit_aktivitas')->default(0);
            $table->unique(['user_id', 'tanggal'], 'uk_user_tanggal');
            $table->foreign('user_id', 'fk_log_user')->references('id')->on('pengguna')->cascadeOnDelete();
        });

        Schema::create('riwayat_aktivitas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('rekomendasi_id')->nullable();
            $table->unsignedSmallInteger('menit')->default(0);
            $table->dateTime('dibuat_pada');
            $table->index(['user_id', 'dibuat_pada'], 'idx_user_waktu');
            $table->foreign('user_id', 'fk_riw_user')->references('id')->on('pengguna')->cascadeOnDelete();
            $table->foreign('rekomendasi_id', 'fk_riw_rek')->references('id')->on('rekomendasi')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_aktivitas');
        Schema::dropIfExists('log_kesehatan');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('rekomendasi');
    }
};
