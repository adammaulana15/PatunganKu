<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Model;

class DuesType extends Model
{
    use BelongsToOrganization;

    protected $fillable = ['name', 'description', 'amount', 'frequency', 'is_active'];

    public const FREQUENCIES = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'once' => 'Sekali bayar'];

    protected $attributes = ['is_active' => true];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'generated_until' => 'date'];
    }

    public function frequencyLabel(): string
    {
        return self::FREQUENCIES[$this->frequency];
    }

    public function isAutomatic(): bool
    {
        return in_array($this->frequency, ['daily', 'weekly'], true);
    }

    // Penanda periode, dipakai untuk mencegah tagihan ganda.
    public function periodFor(\Illuminate\Support\Carbon $date): string
    {
        return match ($this->frequency) {
            'daily' => $date->format('Y-m-d'),
            'weekly' => $date->format('o-\WW'),
            'monthly' => $date->format('Y-m'),
            default => 'once',
        };
    }

    // Membuat tagihan periode yang terlewat sampai hari ini (maksimal 31 periode).
    public function billMissingPeriods(): void
    {
        if (! $this->is_active || ! $this->isAutomatic() || ! $this->generated_until) {
            return;
        }

        $days = $this->frequency === 'daily' ? 1 : 7;
        $next = $this->generated_until->copy()->addDays($days);
        $oldest = today()->subDays($days * 30);

        while ($next->lt($oldest)) {
            $next->addDays($days);
        }

        for (; $next->lte(today()); $next->addDays($days)) {
            $this->billMembers($next->toDateString());
        }
    }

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

        $created = $members->filter(function (Member $member) use ($date) {
            $keys = ['dues_type_id' => $this->id, 'member_id' => $member->id, 'period' => $this->periodFor($date)];

            return DuesBill::firstOrCreate($keys, [
                'month' => $date->month, 'year' => $date->year,
                'amount' => $this->amount, 'due_date' => $date->toDateString(),
            ])->wasRecentlyCreated;
        })->count();

        if ($this->isAutomatic() && (! $this->generated_until || $date->gt($this->generated_until))) {
            $this->forceFill(['generated_until' => $date->toDateString()])->save();
        }

        return $created;
    }
}
