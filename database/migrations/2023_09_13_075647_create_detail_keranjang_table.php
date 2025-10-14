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
        Schema::create('detail_keranjang', function (Blueprint $table) {
            $table->id();
            $table->string('jumlah');
            $table->unsignedBigInteger('aset_id');
            $table->unsignedBigInteger('keranjang_id');
            $table->foreign('aset_id')->references('id')->on('aset');
            $table->foreign('keranjang_id')->references('id')->on('keranjang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_keranjang');
    }
};
