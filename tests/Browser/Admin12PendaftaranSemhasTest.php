<?php

namespace Tests\Browser;

use App\Models\SeminarSidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin12PendaftaranSemhasTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-pendaftaran-semhas
     */
    public function admin_kelola_pendaftaran_seminar_hasil(): void
    {

        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');


        $tgs_id = TugasAkhir::where('mahasiswa_id', 1947)->where('deleted_at', null)->where('status', 'Diterima')->first()->id;
        SeminarSidang::create([
            'tugas_akhir_id' => $tgs_id,
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'tahapan_ta' => 'Seminar Hasil',
            'status_pendaftaran' => 'Menunggu Verifikasi',
            'file_dokumen_ta' => 'proposal.pdf',
            'total_nilai_akhir' => 70,
        ]);





        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('admin.index.semhas'));
        });
    }

    /**
     * @test 
     * @group admin-kelola-pendaftaran-semhas
     */
    public function admin_lihat_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail');
        });
    }

    /**
     * @test 
     * @group admin-kelola-pendaftaran-semhas
     */
    public function admin_tolak_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->scrollTo('.tolak')
                ->pause(1000)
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
     * @group admin-kelola-pendaftaran-semhas
     */
    public function admin_ubah_alasan_penolakan_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail')
                ->pause(3000)
                ->scrollTo('.tolak')
                ->pause(1000)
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
     * @group admin-kelola-pendaftaran-semhas
     */
    public function admin_terima_pendaftaran_seminar_hasil(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->clickLink('Detail')
                ->pause(3000)
                ->scrollTo('.terima')
                ->pause(1000)
                ->click('.terima')
                ->pause(3000)
                ->type('#tanggal', '2052024')
                ->pause(2000)
                ->type('#tempat', 'Pontianak')
                ->pause(2000)
                ->type('#waktu', '1230AM')
                ->pause(2000)
                ->assertSee('Simpan')
                ->click('#action_uji')
                ->pause(2000)
                ->click('.swal2-confirm')
                ->pause(12000);
        });
    }



    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-semhas
     */

    public function admin_kelola_penerimaan_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit(route('admin.index.penerimaan.semhas'));
        });
    }
    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-semhas
     */
    public function admin_lihat_penerimaan_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail');
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-semhas
     */
    public function admin_ubah_detail_penerimaan_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->scrollTo('.terima')
                ->pause(3000)
                ->click('.terima')
                ->pause(3000)
                ->type('#tempat', 'Gedung A1')
                ->assertSee('Simpan')
                ->click('#action_uji')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-semhas
     */
    public function admin_unduh_berita_acara_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->clickLink('Detail')
                ->pause(5000)
                ->click('#berita-acara')
                ->pause(5000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-penerimaan-pendaftaran-semhas
     */
    public function admin_hapus_penerimaan_pendaftaran_seminar_hasil(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit(route('admin.index.penerimaan.semhas'))
                ->pause(5000)
                ->click('#master')
                ->pause(500)
                ->click('#bulk_delete')
                ->pause(500)
                ->click('.swal2-confirm')
                ->pause(3000);
        });
    }
}
