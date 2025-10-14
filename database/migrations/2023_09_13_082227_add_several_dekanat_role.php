<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Role::create([
            'name' => 'wadek-satu',
            'display_name' => 'Wakil Dekan 1', // optional
            'description' => 'Wakil Dekan Bidang Akademik', // optional
        ]);
        Role::create([
            'name' => 'wadek-dua',
            'display_name' => 'Wakil Dekan 2', // optional
            'description' => 'Wakil Dekan Bidang Umum dan Keuangan', // optional
        ]);
        Role::create([
            'name' => 'wadek-tiga',
            'display_name' => 'Wakil Dekan 3', // optional
            'description' => 'Wakil Dekan Bidang Kemahasiswaan', // optional
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
