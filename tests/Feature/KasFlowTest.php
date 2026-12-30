<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KasFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    // Pengaman: tes tidak boleh menyentuh database MySQL.
    protected function beforeRefreshingDatabase()
    {
        if (config('database.connections.'.config('database.default').'.database') !== ':memory:') {
            $this->fail('Jalankan "php artisan optimize:clear" lalu periksa phpunit.xml.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed();
        $this->admin = User::where('email', 'admin@kasukm.test')->firstOrFail();
        $this->member = User::where('email', 'anggota@kasukm.test')->firstOrFail();
    }

    private function unpaidBill()
    {
        return $this->member->member->bills()->where('status', 'unpaid')->firstOrFail();
    }

    private function pay($bill, int $amount)
    {
        return $this->actingAs($this->member)->post(route('member.pay', $bill), [
            'proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            'payment_date' => now()->toDateString(),
            'transfer_amount' => $amount,
        ]);
    }

    public function test_alur_bayar_tolak_ulang_dan_setujui(): void
    {
        $bill = $this->unpaidBill();
        $before = Transaction::balance();

        $this->pay($bill, $bill->amount)->assertRedirect(route('member.bills'));
        $this->assertSame('pending', $bill->fresh()->status);

        $this->actingAs($this->admin)->post(route('admin.payments.reject', $bill), ['reason' => 'Bukti buram']);
        $this->assertSame('Ditolak', $bill->fresh()->statusLabel());

        $this->pay($bill, $bill->amount);
        $this->actingAs($this->admin)->post(route('admin.payments.approve', $bill));
        $this->post(route('admin.payments.approve', $bill))->assertSessionHasErrors('status');

        $this->assertSame('paid', $bill->fresh()->status);
        $this->assertSame(1, Transaction::where('dues_bill_id', $bill->id)->count());
        $this->assertSame($before + $bill->amount, Transaction::balance());
    }

    public function test_nominal_kurang_tidak_dapat_disetujui(): void
    {
        $bill = $this->unpaidBill();
        $this->pay($bill, $bill->amount - 1000);

        $this->actingAs($this->admin)->post(route('admin.payments.approve', $bill))->assertSessionHasErrors('status');
        $this->assertSame('pending', $bill->fresh()->status);
    }

    public function test_hak_akses(): void
    {
        $other = $this->admin->newQuery()->where('role', 'member')->whereKeyNot($this->member->id)->firstOrFail();
        $bill = $this->unpaidBill();
        $this->pay($bill, $bill->amount);

        $this->actingAs($other)->get(route('payment-proofs.show', $bill))->assertForbidden();
        $this->actingAs($other)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->member)->get(route('payment-proofs.show', $bill))->assertOk();
    }

    public function test_semua_halaman_dan_ekspor_terbuka(): void
    {
        foreach (['/', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }

        $bill = $this->unpaidBill();
        $this->actingAs($this->member);
        foreach (['dashboard', 'profile', 'bills', 'history', 'transparency'] as $page) {
            $this->get(route("member.$page"))->assertOk();
        }
        $this->get(route('member.pay.form', $bill))->assertOk();

        $this->actingAs($this->admin);
        $urls = [
            route('admin.dashboard'), route('admin.members.index'), route('admin.members.create'),
            route('admin.members.edit', $this->member->member), route('admin.bills.index'),
            route('admin.bills.create'), route('admin.bills.edit', $bill), route('admin.payments.index'),
            route('admin.payments.show', $bill), route('admin.transactions.index'),
            route('admin.transactions.create'),
            route('admin.transactions.edit', Transaction::whereNull('dues_bill_id')->firstOrFail()),
            route('admin.reports.index'), route('admin.settings.edit'),
        ];
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('admin.reports.pdf', ['period' => 'year']))->assertDownload('laporan-kas.pdf');
        $this->get(route('admin.reports.csv', ['period' => 'year']))->assertDownload('laporan-kas.csv');
    }
}
