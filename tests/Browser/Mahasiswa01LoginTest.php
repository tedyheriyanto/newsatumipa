<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class Mahasiswa01LoginTest extends DuskTestCase
{
    /**
     * @test 
     * @group mahasiswa-login
     */
    public function mahasiswa_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Tedy Heriyanto',
            'nim_nip' => 'H1101181022',
            'prodi_id' => 1,
        ])->addRole('mahasiswa');

        $this->browse(function (Browser $browser) use ($user) {

            $browser->visit('/login')
                ->type('loginname', $user->nim_nip)
                ->type('password', 'password')
                ->assertSee('Masuk')
                ->click('#login')
                ->pause(100000);
        });
    }
}
