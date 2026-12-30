<?php

namespace Tests\Feature;

use App\Models\DuesType;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasIuranTest extends TestCase
{
    use RefreshDatabase;

    public function test_beberapa_jenis_iuran(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@kasukm.test')->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('admin.bills.store'), [
            'name' => 'Sumbangan Acara', 'amount' => 50000, 'frequency' => 'once', 'due_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $type = DuesType::where('name', 'Sumbangan Acara')->firstOrFail();
        $members = Member::where('status', 'active')->count();
        $this->assertSame($members, $type->bills()->count());

        // Menagih ulang di bulan lain tidak menggandakan iuran sekali bayar.
        $this->post(route('admin.dues.generate', $type), ['due_date' => now()->addMonths(2)->toDateString()]);
        $this->assertSame($members, $type->bills()->count());

        $this->get(route('admin.bills.index'))->assertOk()->assertSee('Sumbangan Acara');
        $this->get(route('admin.dues.show', $type))->assertOk();
        $this->get(route('admin.dues.edit', $type))->assertOk();
        $this->get(route('admin.reports.pdf', ['period' => 'year']))->assertOk();

        $this->actingAs(User::where('email', 'anggota@kasukm.test')->firstOrFail())
            ->get(route('member.bills'))->assertOk()->assertSee('Sumbangan Acara');
    }
}
