<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Dosen01LoginTest extends DuskTestCase
{
    /**
     * @test 
     * @group kaprodi-login
     */
    public function login_dosen(): void
    {
        $user = User::factory()->create([
            'nim_nip' => '198411132015041001',
            'prodi_id' => 1,
        ])->addRole('dosen');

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
