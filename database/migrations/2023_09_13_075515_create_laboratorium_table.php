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
        Schema::create('laboratorium', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lab');
            $table->unsignedBigInteger('prodi_id');
            $table->unsignedBigInteger('kalab_id');
            $table->timestamps();
            $table->foreign('prodi_id')->references('id')->on('prodi');
            $table->foreign('kalab_id')->references('id')->on('dosen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratorium');
    }
};
