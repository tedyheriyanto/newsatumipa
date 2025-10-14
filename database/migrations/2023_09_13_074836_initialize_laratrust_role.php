<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Permission;
use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $superadmin = Role::create([
            'name' => 'superadministrator',
            'display_name' => 'Administrator Sistem',
            'description' => 'Yang memanage semua fitur di sistem',
        ]);
        $admin = Role::create([
            'name' => 'administrator',
            'display_name' => 'Administrator',
            'description' => 'Seperti Operator',
        ]);
        $dosen = Role::create([
            'name' => 'dosen',
            'display_name' => 'Dosen',
            'description' => 'Dosen yang berada pada setiap prodi',
        ]);
        $mahasiswa = Role::create([
            'name' => 'mahasiswa',
            'display_name' => 'Mahasiswa',
            'description' => 'Mahasiswa yang berada pada setiap prodi',
        ]);

        $kalab = Role::create([
            'name' => 'kalab',
            'display_name' => 'Kepala Laboratorium',
            'description' => 'Dosen yang mengepalai Laboratorium',
        ]);
        $kajur = Role::create([
            'name' => 'kajur',
            'display_name' => 'Ketua Jurusan',
            'description' => 'Dosen yang mengepalai Jurusan',
        ]);
        $kaprodi = Role::create([
            'name' => 'kaprodi',
            'display_name' => 'Ketua Program Studi',
            'description' => 'Dosen yang mengepalai Program Studi',
        ]);
        $tatausaha = Role::create([
            'name' => 'tata-usaha',
            'display_name' => 'Staff Tata Usaha',
            'description' => 'Pgawai yang bertindak selaku Tata Usaha',
        ]);

        $dashboard = Permission::create([
            'name' => 'dashboard-admin',
        ]);
        $dosen_permission = Permission::create([
            'name' => 'dashboard-dosen',
        ]);
        $mahasiswa_permission = Permission::create([
            'name' => 'dashboard-mahasiswa',
        ]);

        $admin->givePermissions([$dashboard, $dosen_permission]);
        $dosen->givePermissions([$dosen_permission]);
        $mahasiswa->givePermissions([$mahasiswa_permission]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
