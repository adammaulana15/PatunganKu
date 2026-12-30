<?php

namespace Tests\Feature;

use App\Models\DuesType;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasHarianTest extends TestCase
{
    use RefreshDatabase;

    public function test_tagihan_harian_dan_mingguan_otomatis(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@kasukm.test')->firstOrFail());
        $members = Member::where('status', 'active')->count();

        foreach (['daily' => 'Harian Uji', 'weekly' => 'Mingguan Uji'] as $frequency => $name) {
            $this->post(route('admin.bills.store'), [
                'name' => $name, 'amount' => 2000, 'frequency' => $frequency, 'due_date' => today()->toDateString(),
            ])->assertSessionHasNoErrors();
        }
        $daily = DuesType::where('name', 'Harian Uji')->firstOrFail();
        $weekly = DuesType::where('name', 'Mingguan Uji')->firstOrFail();

        $this->travel(14)->days();
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk();
        $this->assertSame($members * 15, $daily->bills()->count());
        $this->assertSame($members * 3, $weekly->bills()->count());

        $this->put(route('admin.dues.update', $daily), ['name' => 'Harian Uji', 'amount' => 2000, 'is_active' => 0]);
        $this->travel(3)->days();
        $this->get(route('admin.dues.show', $daily))->assertOk();
        $this->assertSame($members * 15, $daily->bills()->count());
    }
}
