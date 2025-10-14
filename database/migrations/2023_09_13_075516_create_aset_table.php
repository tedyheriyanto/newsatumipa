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
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('laboratorium_id');
            $table->unsignedBigInteger('kategori_id');
            $table->string('nama_aset');
            $table->string('jumlah_aset');
            $table->string('status');
            $table->string('foto');
            $table->string('deskripsi');
            $table->timestamps();
            $table->foreign('laboratorium_id')->references('id')->on('laboratorium');
            $table->foreign('kategori_id')->references('id')->on('kategori_aset');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
