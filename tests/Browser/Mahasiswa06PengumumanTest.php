<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Mahasiswa06PengumumanTest extends DuskTestCase
{
    /**
     * @test 
     * @group mahasiswa-lihat-pengumuman
     */
    public function mahasiswa_lihat_pengumuman(): void
    {
        $user = User::factory()->create([
            'name' => 'Tedy Heriyanto',
            'nim_nip' => 'H1101181022',
            'prodi_id' => 1,
        ])->addRole('mahasiswa');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('mahasiswa.pengumuman'));
        });
    }
}
