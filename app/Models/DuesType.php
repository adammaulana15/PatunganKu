<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class DuesType extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['name', 'description', 'amount', 'frequency'];

    public function bills()
    {
        return $this->hasMany(DuesBill::class);
    }

    public function scopeWithSummary($query)
    {
        return $query
            ->withCount(['bills', 'bills as paid_count' => fn ($q) => $q->where('status', 'paid'),
                'bills as pending_count' => fn ($q) => $q->where('status', 'pending')])
            ->withSum(['bills as collected' => fn ($q) => $q->where('status', 'paid')], 'transfer_amount')
            ->withSum(['bills as outstanding' => fn ($q) => $q->where('status', '!=', 'paid')], 'amount')
            ->orderBy('name');
    }

    // Membuat tagihan untuk anggota aktif yang belum memilikinya.
    public function billMembers(string $dueDate, ?int $memberId = null): int
    {
        $date = \Illuminate\Support\Carbon::parse($dueDate);
        $members = Member::where('status', 'active')->when($memberId, fn ($q) => $q->whereKey($memberId))->get();

        return $members->filter(function (Member $member) use ($date) {
            $keys = ['dues_type_id' => $this->id, 'member_id' => $member->id];
            if ($this->frequency === 'monthly') {
                $keys += ['month' => $date->month, 'year' => $date->year];
            }

            return DuesBill::firstOrCreate($keys, [
                'month' => $date->month, 'year' => $date->year,
                'amount' => $this->amount, 'due_date' => $date->toDateString(),
            ])->wasRecentlyCreated;
        })->count();
    }
}
