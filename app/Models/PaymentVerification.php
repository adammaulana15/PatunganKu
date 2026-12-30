<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentVerification extends Model
{
    protected $fillable = ['dues_bill_id', 'user_id', 'action', 'reason'];

    public function bill()
    {
        return $this->belongsTo(DuesBill::class, 'dues_bill_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
