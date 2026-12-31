<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasMasukanTest extends TestCase
{
    use RefreshDatabase;

    public function test_kirim_dan_kelola_masukan(): void
    {
        $this->get('/')->assertOk()->assertSee('Kritik dan saran');
        $this->post(route('feedback.store'), ['category' => 'saran', 'message' => 'pendek'])->assertSessionHasErrors('message');
        $this->post(route('feedback.store'), ['category' => 'saran', 'message' => 'Tambahkan pengingat otomatis.'])->assertSessionHas('success');
        $this->assertDatabaseCount('feedback', 1);

        $this->get(route('super.feedback'))->assertRedirect(route('super.login'));
        $this->withSession(['super_seen' => now()->timestamp])->get(route('super.feedback'))
            ->assertOk()->assertSee('Tambahkan pengingat otomatis.');
    }
}
