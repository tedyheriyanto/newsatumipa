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
        Schema::create('seminar_sidang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_akhir_id')->nullable();
            $table->foreign('tugas_akhir_id')->references('id')->on('tugas_akhir');
            $table->unsignedBigInteger('prodi_id')->nullable();
            $table->foreign('prodi_id')->references('id')->on('prodi');
            $table->unsignedBigInteger('mahasiswa_id')->nullable();
            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswa');
            $table->enum('tahapan_ta', ['Seminar Proposal', 'Seminar Hasil', 'Sidang Akhir']);
            $table->enum('status_pendaftaran', ['Menunggu Verifikasi', 'Diterima', 'Ditolak'])->default('Menunggu Verifikasi');
            $table->date('tanggal_pelaksanaan');
            $table->time('jam_pelaksanaan');
            $table->string('tempat_pelaksanaan');
            $table->string('file_proposal');
            $table->string('file_lampiran')->nullable();
            $table->float('total_nilai_pembimbing_1')->nullable();
            $table->float('total_nilai_pembimbing_2')->nullable();
            $table->float('total_nilai_penguji_1')->nullable();
            $table->float('total_nilai_penguji_2')->nullable();
            $table->string('catatan_ta_pembimbing_1')->nullable();
            $table->string('catatan_ta_pembimbing_2')->nullable();
            $table->string('catatan_ta_penguji_1')->nullable();
            $table->string('catatan_ta_penguji_2')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('verification_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_sidang');
    }
};
