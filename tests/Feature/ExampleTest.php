<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_dapat_dibuka(): void
    {
        foreach (['/', '/about', '/curriculum-vitae', '/portofolio', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pesan_kontak_tersimpan(): void
    {
        $this->post('/contact', [
            'nama' => 'Budi', 'email' => 'budi@example.com',
            'subjek' => 'Halo', 'pesan' => 'Ini pesan percobaan.',
        ])->assertRedirect('/contact')->assertSessionHas('sukses');

        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com']);
    }

    public function test_input_kosong_dan_bot_ditolak(): void
    {
        $this->post('/contact', ['website' => 'spam'])
            ->assertSessionHasErrors(['nama', 'email', 'subjek', 'pesan', 'website']);
    }
}
