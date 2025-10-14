<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $user_administrator = User::create([
            'name' => 'Si Administrator',
            'nim_nip' => 'a1231234',
            'email' => 'administrator@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_administrator->addRole('administrator');

        $user_mahasiswa = User::create([
            'name' => 'Si mahasiswa',
            'nim_nip' => 'a1231234',
            'email' => 'mahasiswa@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_mahasiswa->addRole('mahasiswa');

        $user_kalab = User::create([
            'name' => 'Si kalab',
            'nim_nip' => 'a1231234',
            'email' => 'kalab@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_kalab->addRole('kalab');

        $user_kajur = User::create([
            'name' => 'Si kajur',
            'nim_nip' => 'a1231234',
            'email' => 'kajur@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_kajur->addRole('kajur');

        $user_kaprodi = User::create([
            'name' => 'Si kaprodi',
            'nim_nip' => 'a1231234',
            'email' => 'kaprodi@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_kaprodi->addRole('kaprodi');

        $user_tata_usaha = User::create([
            'name' => 'Si tata usaha',
            'nim_nip' => 'a1231234',
            'email' => 'tata usaha@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_tata_usaha->addRole('tata-usaha');

        $user_tendik = User::create([
            'name' => 'Si tendik',
            'nim_nip' => 'a1231234',
            'email' => 'tendik@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_tendik->addRole('tendik');

        $user_sekprodi = User::create([
            'name' => 'Si sekprodi',
            'nim_nip' => 'a1231234',
            'email' => 'sekprodi@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_sekprodi->addRole('sekprodi');

        $user_sekjur = User::create([
            'name' => 'Si sekjur',
            'nim_nip' => 'a1231234',
            'email' => 'sekjur@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_sekjur->addRole('sekjur');

        $user_kabag = User::create([
            'name' => 'Si kabag',
            'nim_nip' => 'a1231234',
            'email' => 'kabag@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_kabag->addRole('kabag');

        $user_kasubbag = User::create([
            'name' => 'Si kasubbag',
            'nim_nip' => 'a1231234',
            'email' => 'kasubbag@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_kasubbag->addRole('kabag');

        $user_dekan = User::create([
            'name' => 'Si dekan',
            'nim_nip' => 'a1231234',
            'email' => 'dekan@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_dekan->addRole('dekan');

        $user_wadek = User::create([
            'name' => 'Si wadek',
            'nim_nip' => 'a1231234',
            'email' => 'wadek@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_wadek->addRole('wadek');

        $user_operator_akademik = User::create([
            'name' => 'Si operator_akademik',
            'nim_nip' => 'a1231234',
            'email' => 'operator_akademik@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);

        $user_operator_akademik->addRole('operator-akademik');

        $user_wadek_satu = User::create([
            'name' => 'Si wadek_satu',
            'nim_nip' => 'a1231234',
            'email' => 'wadek_satu@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_wadek_satu->addRole('wadek-satu');

        $user_wadek_dua = User::create([
            'name' => 'Si wadek_dua',
            'nim_nip' => 'a1231234',
            'email' => 'wadek_dua@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_wadek_dua->addRole('wadek-dua');

        $user_wadek_tiga = User::create([
            'name' => 'Si wadek_tiga',
            'nim_nip' => 'a1231234',
            'email' => 'wadek_tiga@sembarang.com',
            'password' => Hash::make('passwordgueh'),
        ]);
        $user_wadek_tiga->addRole('wadek-tiga');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
