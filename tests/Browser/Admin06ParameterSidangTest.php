<?php

namespace Tests\Browser;

use App\Models\ParameterPenilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin06ParameterSidangTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-parameter-sidang
     */
    public function admin_kelola_parameter_sidang_akhir(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');

        ParameterPenilaian::create([
            'tahapan_ta' => 'Sidang Akhir',
            'indikator' => 'Penggunaan tutur bahasa yang baik dan benar',
            'persentase' => '10',
            'prodi_id' => 1,
        ]);

        ParameterPenilaian::create([
            'tahapan_ta' => 'Sidang Akhir',
            'indikator' => 'Ketepatan penggunaan waktu',
            'persentase' => '5',
            'prodi_id' => 1,
        ]);
        $this->browse(function (Browser $browser)  use ($user) {
            $browser->loginAs($user)
                ->visit(route('admin.index.parameter.sidang'));
        });
    }

    /**
     * @test 
     * @group admin-kelola-parameter-sidang
     */
    public function admin_tambah_parameter_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Tambah')
                ->pause(2000)
                ->type('.ck-content', 'Ketepatan penjelasan')
                ->type('persentase', '50%')
                ->assertSee('Simpan')
                ->click('#submit-button');
        });
    }

    /**
     * @test 
     * @group admin-kelola-parameter-sidang
     */
    public function admin_ubah_parameter_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->clickLink('Ubah')
                ->pause(3000)
                ->type('.ck-content', 'Kelengkapan materi presentasi')
                ->type('persentase', '50%')
                ->assertSee('Simpan')
                ->clickAndWaitForReload('#submit-button');
        });
    }

    /**
     * @test 
     * @group admin-kelola-parameter-sidang
     */
    public function admin_hapus_parameter_sidang_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->click('.delete')
                ->click('.swal2-confirm');
        });
    }
}
