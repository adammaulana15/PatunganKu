<?php

namespace Tests\Feature;

use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_grup_pribadi_dan_developer(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@kasukm.test')->firstOrFail();
        $member = User::where('email', 'anggota@kasukm.test')->firstOrFail();
        $other = User::where('role', 'member')->whereKeyNot($member->id)->firstOrFail();

        $this->actingAs($member)->postJson(route('chat.send'), ['thread' => $member->id, 'body' => 'Halo bendahara'])->assertOk();
        $this->actingAs($other)->getJson(route('chat.messages', ['thread' => $member->id]))->assertForbidden();

        $bill = $member->member->bills()->where('status', 'unpaid')->firstOrFail();
        $this->actingAs($admin)->postJson(route('chat.send'), ['thread' => $member->id, 'bill_id' => $bill->id])->assertOk();
        $this->getJson(route('chat.messages', ['thread' => $member->id]))->assertOk()->assertJsonPath('messages.1.type', 'reminder');
        $this->get(route('chat.index'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk();

        $group = OrganizationSetting::firstOrFail()->id;
        $users = User::count();
        $this->withSession(['super_seen' => now()->timestamp]);
        $this->postJson(route('super.chat.send', $group), ['body' => 'Halo dari developer'])->assertOk();
        $this->getJson(route('super.chat.messages', $group))->assertJsonPath('messages.0.name', 'Developer')->assertJsonCount(1, 'messages');
        $this->assertSame($users, User::count());
    }
}
