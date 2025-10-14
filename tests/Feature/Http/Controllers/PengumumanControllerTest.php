<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class PengumumanControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {

        $user = User::factory()->create()->addRole('administrator');;
        $response = $this->actingAs($user)->post(route(name: 'admin.pengumuman.store'), [
            'judul_pengumuman' => fake()->words(nb: 3, asText: true),
            'isi_pengumuman' => fake()->words(nb: 4, asText: true),
        ]);
        $response->assertStatus(status: 302);
        $response->assertRedirect(route(name: 'admin.pengumuman'));
    }
}
