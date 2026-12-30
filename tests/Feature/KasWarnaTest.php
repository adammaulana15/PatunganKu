<?php

namespace Tests\Feature;

use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasWarnaTest extends TestCase
{
    use RefreshDatabase;

    public function test_warna_dashboard_per_kelompok(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@kasukm.test')->firstOrFail();
        $data = ['name' => 'Komunitas Uji', 'bank_name' => 'Bank', 'account_number' => '1',
            'account_holder' => 'Uji', 'default_amount' => 1000];

        $this->actingAs($admin)->put(route('admin.settings.update'), $data + ['theme_color' => '#FFFF00'])
            ->assertSessionHasNoErrors();

        // Warna terang digelapkan sebelum dipakai.
        $theme = OrganizationSetting::firstOrFail()->themeShades();
        $this->assertNotSame('#FFFF00', $theme[1]);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee($theme[0]);

        $this->put(route('admin.settings.update'), $data + ['theme_color' => 'red;}'])
            ->assertSessionHasErrors('theme_color');
    }
}
