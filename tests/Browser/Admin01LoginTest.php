<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Admin01LoginTest extends DuskTestCase
{
    /**
     * @test 
     * @group admin-login
     */
    public function  admin_login(): void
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
                ->pause(10000);
        });
    }
}
