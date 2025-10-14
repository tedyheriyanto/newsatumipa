<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\Minat;
use App\Models\TugasAkhir;
use App\Models\User;

class Mahasiswa02JudulTugasAkhirTest extends DuskTestCase
{
    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_kelola_judul_tugas_akhir(): void
    {

        $user = User::factory()->create([
            'name' => 'Tedy Heriyanto',
            'nim_nip' => 'H1101181022',
            'prodi_id' => 1,
        ])->addRole('mahasiswa');


        Minat::create([
            'minat' => 'Design',
            'prodi_id' => 1,
        ]);
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('mahasiswa.index.tugas.akhir'));
        });
    }

    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_daftar_judul_tugas_akhir(): void
    {
        TugasAkhir::create([
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'judul' => 'judul ta saya',
            'bidang_minat_id' => 2,
            'status' => 'Ditolak',
            'alasan_penolakan' => 'Lampiran kurang',
            'dosen_pembimbing_1_id' => 99,
            'dosen_pembimbing_2_id' => 100,
            'dosen_penguji_1_id' => 98,
            'dosen_penguji_2_id' => 97,
            'verification_at' => now(),

        ]);
        $this->browse(function (Browser $browser) {
            $browser->click('#daftar-judul')
                ->pause(2000)
                ->type('#judul', 'judul 3')
                ->pause(2000)
                ->select('#bidangMinat', '2')
                ->pause(2000)
                ->select('#pembimbing1', '99')
                ->pause(2000)
                ->select('#pembimbing2', '100')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->pause(2000)
                ->click('#submit-button')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_ubah_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Ubah')
                ->pause(2000)
                ->select('#pembimbing2', '97')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->pause(2000)
                ->clickAndWaitForReload('#submit-button')
                ->pause(10000);
        });
    }

    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_hapus_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->click('.delete')
                ->pause(500)
                ->click('.swal2-confirm')
                ->pause(2000);
        });
    }

    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_lihat_alasan_penolakan_pendaftaran_judul_tugas_akhir(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->clickAtPoint($x = 900, $y = 200)
                ->pause(3000)
                ->click('.alasan')
                ->pause(5000);
        });
    }
    /**
     * @test 
     * @group mahasiswa-kelola-judul
     */
    public function mahasiswa_lihat_detail_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickAtPoint($x = 900, $y = 200)
                ->pause(2000)
                ->clickLink('Detail')
                ->pause(5000);
        });
    }
}
