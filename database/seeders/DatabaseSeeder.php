<?php

namespace Database\Seeders;

use App\Models\DuesBill;
use App\Models\DuesType;
use App\Models\Member;
use App\Models\OrganizationSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $organization = OrganizationSetting::create([
            'name' => 'UKM Teknologi Informasi',
            'bank_name' => 'Bank Contoh',
            'account_number' => '0000000000',
            'account_holder' => 'Bendahara UKM',
            'default_amount' => 20000,
        ]);

        $admin = User::factory()->create([
            'name' => 'Bendahara', 'email' => 'admin@kasukm.test', 'password' => 'Admin123!',
        ]);
        $admin->forceFill(['role' => 'admin', 'organization_id' => $organization->id])->save();
        // Data contoh berikutnya otomatis masuk ke UKM ini.
        Auth::setUser($admin);

        $demo = User::factory()->create([
            'name' => 'Anggota Demo', 'email' => 'anggota@kasukm.test', 'password' => 'Anggota123!',
        ]);
        $members = Member::factory(8)->create()
            ->prepend(Member::factory()->create(['user_id' => $demo->id]));

        $kas = DuesType::create(['name' => 'Iuran Kas', 'amount' => 20000, 'frequency' => 'monthly']);
        $kaos = DuesType::create(['name' => 'Kaos Organisasi', 'amount' => 85000, 'frequency' => 'once']);
        foreach ($members as $member) {
            DuesBill::factory()->create(['dues_type_id' => $kaos->id, 'member_id' => $member->id, 'amount' => 85000]);
        }

        // Iuran 6 bulan terakhir; bulan berjalan dibiarkan belum lunas.
        foreach (range(5, 0) as $i) {
            $period = now()->startOfMonth()->subMonths($i);
            foreach ($members as $member) {
                $bill = DuesBill::factory()->create([
                    'dues_type_id' => $kas->id,
                    'member_id' => $member->id,
                    'month' => $period->month,
                    'year' => $period->year,
                    'due_date' => $period->copy()->day(25)->toDateString(),
                ]);
                if ($i === 0) {
                    continue;
                }

                $date = $period->copy()->day(10);
                $bill->forceFill(['status' => 'paid', 'transfer_amount' => $bill->amount,
                    'payment_date' => $date, 'verified_by' => $admin->id, 'verified_at' => $date])->save();

                $income = new Transaction(['transaction_date' => $date->toDateString(), 'type' => 'income',
                    'category' => 'Iuran Kas', 'description' => "Pembayaran iuran periode {$period->month}/{$period->year}",
                    'amount' => $bill->amount]);
                $income->forceFill(['dues_bill_id' => $bill->id, 'user_id' => $admin->id])->save();
            }
        }

        Transaction::factory(10)->create(['user_id' => $admin->id]);
        Auth::guard()->forgetUser();
    }
}
