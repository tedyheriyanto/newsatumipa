<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\DatabaseTruncation;

use function Laravel\Prompts\password;

class LoginTest extends DuskTestCase
{
    use DatabaseTruncation;

    /**
     * @test 
     * @group login
     */


    /**
     * @test 
     * @group admin-pengumuman
     */
    public function admin_can_post_pengumuman(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('administrator');



        $this->browse(function (Browser $browser) use ($user) {

            $browser->visit('/login')
                ->type('loginname', $user->nim_nip)
                ->type('password', 'password')
                ->assertSee('Masuk')
                ->click('#login')
                ->pause(20000)
                ->visit('/administrator/pengumuman');
        });


        $post = [
            'title' => 'My First Post',
            'content' => 'This is my first post today',
        ];
        $this->browse(function (Browser $browser) use ($post) {
            $browser->clickLink('Tambah')

                ->assertRouteIs('admin.pengumuman.create')

                ->type('judul', $post['title'])
                ->type('isi', $post['content'])
                ->scrollTo('#btn')

                ->pause(3000)
                ->assertSee('Tambahkan')
                ->click('#btn')
                ->pause(10000);
        });
    }
}
