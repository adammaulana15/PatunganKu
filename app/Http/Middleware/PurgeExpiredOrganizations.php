<?php

namespace App\Http\Middleware;

use App\Services\OrganizationPurger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

// InfinityFree tidak dipakai dengan cron, sehingga pembersihan dipicu oleh kunjungan.
class PurgeExpiredOrganizations
{
    public function __construct(private OrganizationPurger $purger) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Model organisasi otomatis dibatasi pada UKM pengguna yang login.
        $own = $request->user() ? \App\Models\OrganizationSetting::first() : null;

        if ($own?->expires_at?->isPast()) {
            $this->purger->purgeExpired();
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('register');
        }

        if (Cache::add('organization-purge', true, now()->addDay())) {
            $this->purger->purgeExpired();
        }

        return $next($request);
    }
}
