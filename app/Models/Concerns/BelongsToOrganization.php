<?php

namespace App\Models\Concerns;

// Membatasi seluruh query pada UKM milik pengguna yang sedang login.
trait BelongsToOrganization
{
    protected static function bootBelongsToOrganization(): void
    {
        static::addGlobalScope('organization', function ($query) {
            if (auth()->hasUser()) {
                $query->where($query->getModel()->qualifyColumn('organization_id'), auth()->user()->organization_id);
            }
        });

        static::creating(function ($model) {
            if (auth()->hasUser()) {
                $model->organization_id = auth()->user()->organization_id;
            }
        });
    }
}
