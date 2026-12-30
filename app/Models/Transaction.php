<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $fillable = ['transaction_date', 'type', 'category', 'description', 'amount'];

    protected function casts(): array
    {
        return ['transaction_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::creating(function (Transaction $t) {
            $t->transaction_code ??= 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bill()
    {
        return $this->belongsTo(DuesBill::class, 'dues_bill_id');
    }

    public static function balance(): int
    {
        return (int) static::where('type', 'income')->sum('amount')
            - (int) static::where('type', 'expense')->sum('amount');
    }
}
