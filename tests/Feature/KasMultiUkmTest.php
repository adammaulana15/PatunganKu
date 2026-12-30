<?php

namespace Tests\Feature;

use App\Models\DuesBill;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasMultiUkmTest extends TestCase
{
    use RefreshDatabase;

    public function test_ukm_baru_tidak_dapat_melihat_data_ukm_lain(): void
    {
        $this->seed();
        $bill = DuesBill::firstOrFail();
        $member = Member::firstOrFail();
        $name = $member->user->name;

        $this->post('/register', [
            'type' => 'create', 'organization_name' => 'UKM Musik', 'name' => 'Ketua Musik',
            'email' => 'musik@kasukm.test', 'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame('admin', User::where('email', 'musik@kasukm.test')->value('role'));
        $this->get(route('admin.members.index'))->assertOk()->assertDontSee($name);
        $this->get(route('admin.members.edit', $member->id))->assertNotFound();
        $this->get(route('admin.bills.edit', $bill->id))->assertNotFound();
        $this->get(route('payment-proofs.show', $bill->id))->assertNotFound();
        $this->post(route('admin.payments.approve', $bill->id))->assertNotFound();
        $this->assertSame(0, \App\Models\Transaction::balance());
    }

    public function test_data_dihapus_setelah_enam_bulan(): void
    {
        $this->seed();
        $this->travel(7)->months();

        $this->get('/login')->assertOk();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('organization_settings', 0);
    }
}
