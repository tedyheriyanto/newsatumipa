<?php

namespace Tests\Browser;

use App\Models\SeminarSidang;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Dosen04PenilaianSidangTest extends DuskTestCase
{
    /**
     * @test 
     * @group dosen-kelola-penilaian-sidang-akhir
     */
    public function dosen_kelola_penilaian_sidang_akhir(): void
    {
        SeminarSidang::create([
            'tugas_akhir_id' => 3,
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'tahapan_ta' => 'Sidang Akhir',
            'status_pendaftaran' => 'Diterima',
            'file_dokumen_ta' => 'proposal.pdf',
            'verification_at' => now(),
            'tanggal_pelaksanaan' => now(),
            'tempat_pelaksanaan' => 'MIPA',
            'jam_pelaksanaan' => now(),
        ]);

        $user = User::factory()->create([
            'name' => 'Dian Prawira',
            'nim_nip' => '198411132015041000',
            'prodi_id' => 1,
        ])->addRole('dosen');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('dosen.index.sidang'))
                ->pause(5000);
        });
    }

    /**
     * @test 
     * @group dosen-kelola-penilaian-sidang-akhir
     */
    public function dosen_lihat_pendaftaran_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(2000)
                ->clickLink('Detail')
                ->pause(3000);
        });
    }

    /**
     * @test 
     * @group dosen-kelola-penilaian-sidang-akhir
     */
    public function dosen_input_nilai_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit(route('dosen.index.sidang'))
                ->pause(2000)
                ->clickLink('Nilai')
                ->pause(3000)
                ->type('#nilai0', '80')
                ->type('#nilai1', '70')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->pause(2000)
                ->click('#submit-button')
                ->pause(5000);
        });
    }



    /**
     * @test 
     * @group dosen-kelola-riwayat-penilaian-sidang-akhir
     */
    public function dosen_kelola_riwayat_penilaian_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit(route('dosen.index.riwayat.sidang'))
                ->pause(5000);
        });
    }

    /**
     * @test 
     * @group dosen-kelola-riwayat-penilaian-sidang-akhir
     */
    public function dosen_lihat_nilai_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Nilai')
                ->pause(5000);
        });
    }

    /**
     * @test 
     * @group dosen-kelola-riwayat-penilaian-sidang-akhir
     */
    public function dosen_ubah_nilai_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Ubah')
                ->pause(3000)
                ->clear('#nilai1')
                ->type('#nilai1', '75')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->pause(2000)
                ->click('#submit-button')
                ->pause(5000);
        });
    }

    /**
     * @test 
     * @group dosen-kelola-riwayat-penilaian-sidang-akhir
     */
    public function dosen_lihat_pendaftaran_sidang(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(2000)
                ->clickLink('Detail')
                ->pause(3000);
        });
    }
}
