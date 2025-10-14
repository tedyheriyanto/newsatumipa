<?php

use App\Models\Role;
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
        $tendik = Role::create([
            'name' => 'tendik',
            'display_name' => 'Tenaga Kependidikan', // optional
            'description' => 'Tenaga Kependidikan Fakultas MIPA', // optional
        ]);

        $sekprodi = Role::create([
            'name' => 'sekprodi',
            'display_name' => 'Sekretaris Prodi', // optional
            'description' => 'Sekretaris Prodi Fakultas MIPA', // optional
        ]);

        $sekjur = Role::create([
            'name' => 'sekjur',
            'display_name' => 'Sekretaris Jurusan', // optional
            'description' => 'Sekretaris Jurusan Fakultas MIPA', // optional
        ]);

        $kabag = Role::create([
            'name' => 'kabag',
            'display_name' => 'Kepala Bagian', // optional
            'description' => 'Kepala Bagian Fakultas MIPA', // optional
        ]);

        $kasubbag = Role::create([
            'name' => 'kasubbag',
            'display_name' => 'Kepala Sub Bagian', // optional
            'description' => 'Kepala Sub Bagian Fakultas MIPA', // optional
        ]);

        $dekan = Role::create([
            'name' => 'dekan',
            'display_name' => 'Dekan', // optional
            'description' => 'Dekan Fakultas MIPA', // optional
        ]);

        $wadek = Role::create([
            'name' => 'wadek',
            'display_name' => 'Wakil Dekan', // optional
            'description' => 'Wakil Dekan Fakultas MIPA', // optional
        ]);
        $operatorAkademik = Role::create([
            'name' => 'operator-akademik',
            'display_name' => 'Operator Akademik', // optional
            'description' => 'Operator Akademik Fakultas MIPA', // optional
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
