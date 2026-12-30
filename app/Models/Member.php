<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $fillable = ['user_id', 'member_number', 'nim', 'class_or_division', 'whatsapp', 'join_date', 'status'];

    protected function casts(): array
    {
        return ['join_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bills()
    {
        return $this->hasMany(DuesBill::class);
    }
}
