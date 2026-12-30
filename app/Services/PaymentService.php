<?php

namespace App\Services;

use App\Models\DuesBill;
use App\Models\PaymentProof;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function submit(DuesBill $bill, UploadedFile $file, array $data): void
    {
        DB::transaction(function () use ($bill, $file, $data) {
            $locked = $this->lock($bill, 'unpaid');
            $locked->forceFill([
                'status' => 'pending',
                'payment_proof' => $file->hashName(),
                'transfer_amount' => $data['transfer_amount'],
                'payment_date' => $data['payment_date'],
                'rejection_reason' => null,
            ])->save();

            // Disk Render gratis bersifat sementara, jadi berkas disimpan di database.
            PaymentProof::updateOrCreate(
                ['dues_bill_id' => $locked->id],
                ['mime' => $file->getMimeType(), 'content' => base64_encode($file->get())],
            );
        });
    }

    public function approve(DuesBill $bill, User $admin): void
    {
        DB::transaction(function () use ($bill, $admin) {
            $locked = $this->lock($bill, 'pending');
            if ($locked->transfer_amount < $locked->amount) {
                throw ValidationException::withMessages(['status' => 'Nominal transfer kurang dari tagihan. Tolak pembayaran dan cantumkan alasannya.']);
            }
            $locked->forceFill(['status' => 'paid', 'verified_by' => $admin->id, 'verified_at' => now()])->save();

            $transaction = new Transaction([
                'transaction_date' => now()->toDateString(),
                'type' => 'income',
                'category' => $locked->type?->name ?? 'Iuran',
                // Tanpa nama anggota karena tampil di halaman transparansi.
                'description' => 'Pembayaran '.($locked->type?->name ?? 'iuran').' ('.$locked->periodLabel().')',
                'amount' => $locked->transfer_amount,
            ]);
            $transaction->forceFill(['dues_bill_id' => $locked->id, 'user_id' => $admin->id])->save();

            $locked->verifications()->create(['user_id' => $admin->id, 'action' => 'approved']);
        });
    }

    public function reject(DuesBill $bill, User $admin, string $reason): void
    {
        DB::transaction(function () use ($bill, $admin, $reason) {
            $locked = $this->lock($bill, 'pending');
            $locked->forceFill([
                'status' => 'unpaid',
                'rejection_reason' => $reason,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ])->save();
            $locked->verifications()->create(['user_id' => $admin->id, 'action' => 'rejected', 'reason' => $reason]);
        });
    }

    private function lock(DuesBill $bill, string $expected): DuesBill
    {
        $locked = DuesBill::lockForUpdate()->findOrFail($bill->id);

        if ($locked->status !== $expected) {
            throw ValidationException::withMessages(['status' => 'Status tagihan sudah berubah. Muat ulang halaman.']);
        }

        return $locked;
    }
}
