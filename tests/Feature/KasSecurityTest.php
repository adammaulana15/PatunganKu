<?php

namespace Tests\Feature;

use App\Models\DuesBill;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KasSecurityTest extends TestCase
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

    private function otherMember(): User
    {
        return User::where('role', 'member')->whereKeyNot($this->member->id)->firstOrFail();
    }

    public function test_register_tidak_bisa_menjadi_admin(): void
    {
        $this->post('/register', [
            'type' => 'join', 'join_code' => \App\Models\OrganizationSetting::firstOrFail()->join_code,
            'name' => 'Peserta Baru', 'email' => 'baru@kasukm.test',
            'password' => 'Rahasia123', 'password_confirmation' => 'Rahasia123',
            'class_or_division' => 'TI 3A', 'whatsapp' => '081234567890',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'baru@kasukm.test')->firstOrFail();
        $this->assertSame('member', $user->role);
        $this->assertNotNull($user->member);
        $this->assertNotSame('Rahasia123', $user->password);
    }

    public function test_login_logout_dan_tamu(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post('/login', ['email' => $this->admin->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $this->admin->email, 'password' => 'Admin123!']);
        $this->assertAuthenticatedAs($this->admin);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_crud_anggota(): void
    {
        $this->actingAs($this->admin);
        $data = [
            'name' => 'Uji Anggota', 'email' => 'uji@kasukm.test', 'password' => 'Rahasia123',
            'member_number' => 'UJI-001', 'class_or_division' => 'TI 3B', 'whatsapp' => '081234567890',
            'join_date' => now()->toDateString(), 'status' => 'active',
        ];

        $this->post(route('admin.members.store'), $data)->assertSessionHasNoErrors();
        $member = Member::where('member_number', 'UJI-001')->firstOrFail();

        $this->put(route('admin.members.update', $member), ['name' => 'Nama Diubah', 'password' => ''] + $data)
            ->assertSessionHasNoErrors();
        $this->assertSame('Nama Diubah', $member->user->fresh()->name);

        $this->delete(route('admin.members.destroy', $member));
        $this->assertDatabaseMissing('users', ['email' => 'uji@kasukm.test']);

        // Anggota dengan riwayat keuangan hanya dinonaktifkan.
        $this->delete(route('admin.members.destroy', $this->member->member));
        $this->assertSame('inactive', $this->member->member->fresh()->status);
    }

    public function test_tagihan_tidak_ganda_dan_yang_lunas_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->admin);
        $data = ['name' => 'Iuran Uji', 'frequency' => 'monthly', 'amount' => 20000, 'due_date' => now()->addYear()->toDateString()];

        $this->post(route('admin.bills.store'), $data);
        $type = \App\Models\DuesType::where('name', 'Iuran Uji')->firstOrFail();
        $this->post(route('admin.dues.generate', $type), ['due_date' => $data['due_date']]);
        $this->assertSame(
            Member::where('status', 'active')->count(),
            DuesBill::where('dues_type_id', $type->id)->count()
        );

        $paid = DuesBill::where('status', 'paid')->firstOrFail();
        $this->delete(route('admin.bills.destroy', $paid))->assertStatus(422);
    }

    public function test_unggahan_berbahaya_dan_tagihan_orang_lain_ditolak(): void
    {
        $bill = $this->member->member->bills()->where('status', 'unpaid')->firstOrFail();
        $data = ['payment_date' => now()->toDateString(), 'transfer_amount' => $bill->amount];
        $this->actingAs($this->member);

        $files = [
            UploadedFile::fake()->create('jahat.php', 10, 'application/x-php'),
            UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'),
        ];
        foreach ($files as $file) {
            $this->post(route('member.pay', $bill), $data + ['proof' => $file])->assertSessionHasErrors('proof');
        }

        $this->actingAs($this->otherMember())->post(route('member.pay', $bill), $data)->assertForbidden();
        $this->assertSame('unpaid', $bill->fresh()->status);
    }

    public function test_saldo_mengikuti_transaksi(): void
    {
        $this->actingAs($this->admin);
        $start = Transaction::balance();
        $data = [
            'transaction_date' => now()->toDateString(), 'type' => 'expense',
            'category' => 'Uji', 'description' => 'Transaksi uji', 'amount' => 5000,
        ];

        $this->post(route('admin.transactions.store'), $data);
        $this->assertSame($start - 5000, Transaction::balance());

        $transaction = Transaction::where('description', 'Transaksi uji')->firstOrFail();
        $this->put(route('admin.transactions.update', $transaction), ['amount' => 7000] + $data);
        $this->assertSame($start - 7000, Transaction::balance());

        $this->delete(route('admin.transactions.destroy', $transaction));
        $this->assertSame($start, Transaction::balance());

        $auto = Transaction::whereNotNull('dues_bill_id')->firstOrFail();
        $this->delete(route('admin.transactions.destroy', $auto))->assertStatus(422);
    }

    public function test_privasi_transparansi_dan_validasi_laporan(): void
    {
        $this->actingAs($this->member)->get(route('member.transparency'))
            ->assertOk()->assertDontSee($this->otherMember()->name);

        $this->actingAs($this->admin)->get(route('admin.reports.index', ['period' => 'custom']))
            ->assertSessionHasErrors(['from', 'to']);
    }
}
