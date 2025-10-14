<?php

namespace Tests\Browser;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin02PengumumanTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-kelola-pengumuman
     */
    public function admin_kelola_pengumuman(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');

        Pengumuman::create([
            'judul_pengumuman' => 'Pengumuman Sempro Bulan Februari',
            'isi_pengumuman' => '<p>Isi pengumuman sempro bulan Februari</p>',
            'prodi_id' => 1,
        ]);
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('admin.pengumuman'));
        });
    }

    /**
     * @test 
     * @group admin-kelola-pengumuman
     */
    public function admin_tambah_pengumuman(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->clickLink('Tambah')
                ->type('judul_pengumuman', 'Pengumuman Sempro Januari')
                ->pause(2000)
                ->type('.ck-content', 'Hello World')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->pause(2000)
                ->assertSee('Simpan')
                ->click('#submit-button')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-pengumuman
     */
    public function admin_lihat_pengumuman(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(5000)
                ->clickLink('Detail');
        });
    }

    /**
     * @test 
     * @group admin-kelola-pengumuman
     */
    public function admin_ubah_pengumuman(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Ubah')
                ->type('judul', 'Pengumuman Sempro Bulan Januari')
                ->pause(2000)
                ->scrollTo('#submit-button')
                ->assertSee('Simpan')
                ->click('#submit-button')
                ->pause(12000);
        });
    }

    /**
     * @test 
     * @group admin-kelola-pengumuman
     */
    public function admin_hapus_pengumuman(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail')
                ->pause(2000)
                ->click('.delete')
                ->pause(1000)
                ->click('.swal2-confirm');
        });
    }
}
