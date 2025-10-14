<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $data = [
            [
                'id' => 1,
                'nama_prodi' => 'Sistem Informasi',
                'id_jurusan' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nama_prodi' => 'Sistem Komputer',
                'id_jurusan' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nama_prodi' => 'S1 Kimia',
                'id_jurusan' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'nama_prodi' => 'S2 Kimia',
                'id_jurusan' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'nama_prodi' => 'Biologi',
                'id_jurusan' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'nama_prodi' => 'Fisika',
                'id_jurusan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'nama_prodi' => 'Geofisika',
                'id_jurusan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'nama_prodi' => 'Matematika',
                'id_jurusan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'nama_prodi' => 'Statistika',
                'id_jurusan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'nama_prodi' => 'Ilmu Kelautan',
                'id_jurusan' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        foreach ($data as $dt) {
            DB::table('prodi')->insert([
                'nama_prodi' => $dt['nama_prodi'],
                'id_jurusan' => $dt['id_jurusan'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prodi', function (Blueprint $table) {
            //
        });
    }
};
