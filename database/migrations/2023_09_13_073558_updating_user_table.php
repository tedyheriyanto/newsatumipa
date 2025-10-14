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
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->nullable();
            $table->unsignedBigInteger('prodi_id')->nullable();
            // $table->unsignedBigInteger('id_auth_name')->nullable();
            $table->foreign('prodi_id')->references('id')->on('prodi');
            // $table->foreign('id_auth_name')->references('id')->on('auth_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
