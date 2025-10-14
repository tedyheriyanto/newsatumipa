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
        Schema::create('parameter_penilaian', function(Blueprint $table){
            $table->id();
            $table->enum('tahapan_ta', ['Seminar Proposal','Seminar Hasil','Sidang Akhir']);
            $table->string('nama_parameter');
            $table->string('deskripsi_parameter')->nullable();
            $table->float('persentase')->nullable();
            $table->unsignedBigInteger('prodi_id')->nullable();
            $table->foreign('prodi_id')->references('id')->on('prodi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_penilaian');
    }
};
