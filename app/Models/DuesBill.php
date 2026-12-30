<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DuesBill extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $with = ['type'];

    protected $fillable = ['dues_type_id', 'member_id', 'month', 'year', 'amount', 'due_date', 'period'];

    protected static function booted(): void
    {
        static::creating(function (DuesBill $bill) {
            $type = DuesType::withoutGlobalScopes()->find($bill->dues_type_id);
            if ($type && ! $bill->period) {
                $date = $type->frequency === 'monthly'
                    ? \Illuminate\Support\Carbon::create($bill->year, $bill->month, 1)
                    : \Illuminate\Support\Carbon::parse($bill->due_date);
                $bill->period = $type->periodFor($date);
            }
        });
    }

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
        return match ($this->type?->frequency) {
            'daily' => $this->due_date->format('d-m-Y'),
            'weekly' => 'Minggu '.$this->due_date->isoWeek().'/'.$this->due_date->isoWeekYear(),
            'once' => 'Sekali bayar',
            default => "{$this->month}/{$this->year}",
        };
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
