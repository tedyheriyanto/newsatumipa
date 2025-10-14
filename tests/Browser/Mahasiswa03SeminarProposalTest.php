<?php

namespace Tests\Browser;

use App\Models\SeminarSidang;
use App\Models\TugasAkhir;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class Mahasiswa03SeminarProposalTest extends DuskTestCase
{
    /**
     * @test 
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_kelola_seminar_proposal(): void
    {

        $user = User::factory()->create([
            'name' => 'Tedy Heriyanto',
            'nim_nip' => 'H1101181022',
            'prodi_id' => 1,
        ])->addRole('mahasiswa');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('mahasiswa.index.sempro'));
        });
    }

    /**
     * @test 
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_daftar_seminar_proposal(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->click('#daftar-sempro')
                ->pause(5000)
                ->select('#judul', '3')
                ->pause(2000)
                ->type('#tanggal', '2052024')
                ->pause(2000)
                ->attach('#proposal-input', public_path('testing/Test-proposal.pdf'))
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
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_ubah_seminar_proposal(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Ubah')
                ->pause(2000)
                ->type('#tanggal', '8052024')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->pause(2000)
                ->click('#submit-button')
                ->pause(10000);
        });
        SeminarSidang::create([
            'tugas_akhir_id' => 3,
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'tahapan_ta' => 'Seminar Proposal',
            'status_pendaftaran' => 'Ditolak',
            'file_dokumen_ta' => 'proposal.pdf',
            'alasan_penolakan' => 'Lampiran kurang',
            'verification_at' => now(),
        ]);
    }

    /**
     * @test 
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_hapus_seminar_proposal(): void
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
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_lihat_alasan_penolakan_pendaftaran_seminar_proposal(): void
    {

        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->click('.alasan')
                ->pause(5000);
        });
    }


    /**
     * @test 
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_lihat_seminar_proposal(): void
    {
        SeminarSidang::create([
            'tugas_akhir_id' => 3,
            'mahasiswa_id' => 1947,
            'prodi_id' => 1,
            'tahapan_ta' => 'Seminar Proposal',
            'status_pendaftaran' => 'Diterima',
            'file_dokumen_ta' => 'proposal.pdf',
            'total_nilai_pembimbing_1' => 20,
            'total_nilai_pembimbing_1' => 80,
            'total_nilai_penguji_1' => 70,
            'total_nilai_penguji_1' => 90,
            'total_nilai_akhir' => 80,
            'verification_at' => now(),
        ]);
        $this->browse(function (Browser $browser) {
            $browser->clickAtPoint($x = 900, $y = 200)
                ->pause(2000)
                ->clickLink('Detail')
                ->pause(3000);
        });
    }
    /**
     * @test 
     * @group mahasiswa-kelola-sempro
     */
    public function mahasiswa_lihat_nilai_seminar_proposal(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit(route('mahasiswa.index.sempro'))
                ->pause(3000)
                ->clickLink('Nilai')
                ->pause(3000);
        });
    }
}
