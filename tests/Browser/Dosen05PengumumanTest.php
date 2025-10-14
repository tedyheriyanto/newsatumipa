<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Dosen05PengumumanTest extends DuskTestCase
{
    /**
     * @test 
     * @group dosen-lihat-pengumuman
     */
    public function dosen_lihat_pengumuman(): void
    {
        $user = User::factory()->create([
            'name' => 'Dian Prawira',
            'nim_nip' => '198411132015041000',
            'prodi_id' => 1,
        ])->addRole('dosen');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('dosen.pengumuman'));
        });
    }
}
