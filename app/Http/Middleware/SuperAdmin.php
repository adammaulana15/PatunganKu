<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Sesi berakhir setelah 30 menit tanpa aktivitas.
        if ($request->session()->get('super_seen', 0) < now()->subMinutes(30)->timestamp) {
            $request->session()->forget('super_seen');

            return redirect()->route('super.login');
        }
        $request->session()->put('super_seen', now()->timestamp);

        // Agar data tidak dibatasi oleh akun kelompok yang login di browser yang sama.
        Auth::guard('web')->forgetUser();

        return $next($request);
    }
}
