<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class Kaprodi01LoginTest extends DuskTestCase
{
    /**
     * @test 
     * @group kaprodi-login
     */
    public function  kaprodi_login(): void
    {
        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('kaprodi');

        $this->browse(function (Browser $browser) use ($user) {

            $browser->visit('/login')
                ->type('loginname', $user->nim_nip)
                ->type('password', 'password')
                ->assertSee('Masuk')
                ->click('#login')
                ->pause(10000);
        });
    }
}
