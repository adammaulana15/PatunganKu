<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class KasFotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_ganti_dan_hapus_foto(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'anggota@kasukm.test')->firstOrFail());

        $this->get(route('photo.show'))->assertNotFound();
        $this->post(route('photo.update'), ['photo' => UploadedFile::fake()->create('x.php', 5, 'application/x-php')])
            ->assertSessionHasErrors('photo');
        $this->post(route('photo.update'), ['photo' => UploadedFile::fake()->create('a.jpg', 50, 'image/jpeg')])
            ->assertSessionHasNoErrors();
        $this->get(route('photo.show'))->assertOk();
        $this->get(route('member.profile'))->assertOk()->assertSee('Hapus foto');

        $this->delete(route('photo.destroy'));
        $this->get(route('photo.show'))->assertNotFound();
    }
}
