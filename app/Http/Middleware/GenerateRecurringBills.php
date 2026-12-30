<?php

namespace App\Http\Middleware;

use App\Models\DuesType;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Tanpa cron: tagihan harian dan mingguan dibuat saat anggota atau pengelola berkunjung.
class GenerateRecurringBills
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && $request->user()) {
            // Global scope membatasi hanya iuran milik kelompok pengguna.
            DuesType::whereIn('frequency', ['daily', 'weekly'])->where('is_active', true)->get()
                ->each->billMissingPeriods();
        }

        return $next($request);
    }
}
