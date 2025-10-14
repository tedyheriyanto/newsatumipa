<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class Kaprodi02TugasAkhirTest extends DuskTestCase
{
    /**
     * @test 
     * @group kaprodi-monitoring-tugas-akhir
     */
    public function kaprodi_monitoring_tugas_akhir(): void
    {

        $user = User::factory()->create([
            'nim_nip' => 'H1101181023',
            'prodi_id' => 1,
        ])->addRole('kaprodi');

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit(route('kaprodi.monitoring'));
        });
    }

    /**
     * @test 
     * @group kaprodi-lihat-tugas-akhir
     */
    public function kaprodi_lihat_tugas_akhir(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->pause(3000)
                ->clickLink('Detail');
        });
    }
}
