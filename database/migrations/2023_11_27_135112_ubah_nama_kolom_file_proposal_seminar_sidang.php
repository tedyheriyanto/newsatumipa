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
        Schema::table('seminar_sidang', function (Blueprint $table) {
            // Ganti 'nama_kolom_lama' dengan nama kolom yang ingin diubah
                $table->renameColumn('file_proposal', 'file_dokumen_ta');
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