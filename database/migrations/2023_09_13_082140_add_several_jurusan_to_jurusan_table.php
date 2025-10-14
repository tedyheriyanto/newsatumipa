<?php

use App\Models\Jurusan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $data = [
            [
            'nama_jurusan'=>'Matematika',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Fisika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Kimia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Biologi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Rekayasa Sistem Komputer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Sistem Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan'=>'Ilmu Kelautan',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        foreach ($data as $dt) {
            DB::table('jurusan')->insert([
                'nama_jurusan'=>$dt['nama_jurusan'],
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
        Schema::table('database', function (Blueprint $table) {
            //
        });
    }
};
