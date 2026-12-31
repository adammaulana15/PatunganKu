<?php

namespace App\Services;

use App\Models\DuesBill;
use App\Models\Member;
use App\Models\OrganizationSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrganizationPurger
{
    public function purgeExpired(): void
    {
        $expired = OrganizationSetting::withoutGlobalScopes()->where('expires_at', '<=', now())->get();

        foreach ($expired as $organization) {
            $this->purge($organization->id);
        }
    }

    public function purge(int $id): void
    {
        // Urutan penting karena ada foreign key.
        DB::transaction(function () use ($id) {
            Transaction::withoutGlobalScopes()->where('organization_id', $id)->delete();
            DuesBill::withoutGlobalScopes()->where('organization_id', $id)->delete();
            Member::withoutGlobalScopes()->where('organization_id', $id)->delete();
            User::where('organization_id', $id)->delete();
            OrganizationSetting::withoutGlobalScopes()->whereKey($id)->delete();
        });
    }
}
