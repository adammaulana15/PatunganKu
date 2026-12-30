<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DuesBill extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $with = ['type'];

    protected $fillable = ['dues_type_id', 'member_id', 'month', 'year', 'amount', 'due_date'];

    protected $attributes = ['status' => 'unpaid'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'payment_date' => 'date', 'verified_at' => 'datetime'];
    }

    public function type()
    {
        return $this->belongsTo(DuesType::class, 'dues_type_id');
    }

    public function periodLabel(): string
    {
        return $this->type?->frequency === 'once' ? 'Sekali bayar' : "{$this->month}/{$this->year}";
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function verifications()
    {
        return $this->hasMany(PaymentVerification::class);
    }

    public function statusLabel(): string
    {
        if ($this->status === 'unpaid' && $this->rejection_reason) {
            return 'Ditolak';
        }

        return ['unpaid' => 'Belum Dibayar', 'pending' => 'Menunggu Konfirmasi', 'paid' => 'Lunas'][$this->status];
    }
}
