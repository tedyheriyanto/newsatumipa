<?php

namespace Tests\Browser;

use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin10PendaftaranJudulTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-pendaftaran-judul
     */
    public function admin_kelola_pendaftaran_judul_tugas_akhir(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');

        TugasAkhir::create([
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'judul' => 'judul 1',
            'bidang_minat_id' => 1,
            'status' => 'Menunggu Verifikasi',
            'dosen_pembimbing_1_id' => 99,
            'dosen_pembimbing_2_id' => 100,
        ]);

        TugasAkhir::create([
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'judul' => 'judul 2',
            'bidang_minat_id' => 1,
            'status' => 'Menunggu Verifikasi',
            'dosen_pembimbing_1_id' => 99,
            'dosen_pembimbing_2_id' => 100,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('admin.index.judul'));
        });
    }

    /**
     * @test 
     * @group admin-lihat-pendaftaran-judul
     */
    public function admin_lihat_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(10000)
                ->clickLink('Detail');
        });
    }

    /**
     * @test 
     * @group admin-terima-pendaftaran-judul
     */
    public function admin_terima_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->click('.terima')
                ->pause(3000)
                ->select('#dosuji1', '99')
                ->pause(2000)
                ->select('#dosuji2', '100')
                ->assertSee('Simpan')
                ->click('#action_uji')
                ->pause(2000)
                ->click('.swal2-confirm')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-tolak-pendaftaran-judul
     */
    public function admin_tolak_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail')
                ->click('.tolak')
                ->pause(3000)
                ->type('.ck-content', 'Lampiran kurang')
                ->pause(2000)
                ->assertSee('Simpan')
                ->click('#action_alasan')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-ubah-alasan-penolakan-pendaftaran-judul
     */
    public function admin_ubah_alasan_penolakan_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail')
                ->click('.tolak')
                ->pause(3000)
                ->keys('.ck-content', ['{backspace}'], ['{backspace}'], ['{backspace}'], ['{backspace}'], ['{backspace}'], ['{backspace}'], 'k', 'o', 's', 'o', 'n', 'g')
                ->pause(2000)
                ->assertSee('Simpan')
                ->click('#action_alasan')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-judul
     */
    public function admin_kelola_penerimaan_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->visit(route('admin.index.penerimaan.judul'));
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-judul
     */
    public function admin_lihat_penerimaan_pendaftaran_judul_tugas_akhir(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail');
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-judul
     */
    public function admin_ubah_detail_penerimaan_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->scrollTo('.terima')
                ->assertSee('Ubah')
                ->click('.terima')
                ->pause(2000)
                ->select('#dosuji2', '97')
                ->assertSee('Simpan')
                ->click('#action_uji')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-judul
     */
    public function admin_hapus_penerimaan_pendaftaran_judul_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->click('#master')
                ->pause(500)
                ->click('#bulk_delete')
                ->pause(500)
                ->click('.swal2-confirm')
                ->pause(3000);
        });
    }
}
