<?php

namespace Tests\Browser;

use App\Models\Minat;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin03BidangMinatTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-bidang-minat
     */
    public function admin_kelola_bidang_minat(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');

        Minat::create([
            'minat' => 'Design UI/UX',
            'prodi_id' => 1,
        ]);
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/administrator/minat');
        });
    }

    /**
     * @test 
     * @group admin-kelola-bidang-minat
     */
    public function admin_tambah_bidang_minat(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->clickLink('Tambah')
                ->assertRouteIs('minat.create')
                ->type('minat', 'Analisis')
                ->clickAndWaitForReload('#submit-button');
        });
    }

    /**
     * @test 
     * @group admin-kelola-bidang-minat
     */
    public function admin_ubah_bidang_minat(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(4000)
                ->clickLink('Ubah')
                ->type('minat', 'Programming')
                ->clickAndWaitForReload('#submit-button');
        });
    }

    /**
     * @test 
     * @group admin-kelola-bidang-minat
     */
    public function admin_hapus_bidang_minat(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->click('.delete')
                ->click('.swal2-confirm');
        });
    }
}
