<?php

namespace Tests\Feature;

use App\Models\OrganizationSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasSuperTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_super_admin(): void
    {
        $this->seed();
        config(['superadmin.id' => 'bos', 'superadmin.password_hash' => Hash::make('sandi-uji-panjang')]);
        $this->get('/superadmin')->assertRedirect(route('super.login'));
        $this->post('/superadmin/login', ['id' => 'bos', 'password' => 'salah'])->assertSessionHasErrors('id');
        $this->post('/superadmin/login', ['id' => 'bos', 'password' => 'sandi-uji-panjang'])->assertRedirect(route('super.dashboard'));

        $group = OrganizationSetting::firstOrFail();
        foreach (['/superadmin', '/superadmin/users', '/superadmin/users?offline=7', '/superadmin/groups', "/superadmin/groups/$group->id"] as $url) {
            $this->get($url)->assertOk();
        }

        $member = User::where('email', 'anggota@kasukm.test')->firstOrFail();
        $balance = Transaction::balance();
        $this->delete(route('super.users.destroy', $member->id));
        $this->assertDatabaseMissing('users', ['id' => $member->id]);
        $this->assertSame($balance, Transaction::balance());

        $this->delete(route('super.group.destroy', $group->id), ['confirm' => $group->join_code]);
        $this->assertDatabaseCount('users', 0);
    }
}
