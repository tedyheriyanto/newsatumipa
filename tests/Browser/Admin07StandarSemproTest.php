<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin07StandarSemproTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-standar-kelulusan-sempro
     */
    public function admin_kelola_standar_kelulusan_seminar_proposal(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('admin.index.parameter.sempro'));
        });
    }

    /**
     * @test 
     * @group admin-kelola-standar-kelulusan-sempro
     */
    public function admin_tambah_standar_kelulusan_seminar_proposal(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->scrollTo('#tambah-standar')
                ->pause(2000)
                ->type('#nilai', '80')
                ->assertSee('Tambah')
                ->click('#tambah-standar');
        });
    }

    /**
     * @test 
     * @group admin-kelola-standar-kelulusan-sempro
     */
    public function admin_ubah_standar_kelulusan_seminar_proposal(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->scrollTo('#ubah-standar')
                ->pause(2000)
                ->type('#nilai_edit', '90')
                ->assertSee('Atur')
                ->click('#ubah-standar');
        });
    }
}
