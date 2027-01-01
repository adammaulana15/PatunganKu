<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Ditulis paling sering sekali per menit.
        if ($user) {
            DB::table('users')->where('id', $user->id)
                ->where(fn ($q) => $q->whereNull('last_seen_at')->orWhere('last_seen_at', '<', now()->subMinute()))
                ->update(['last_seen_at' => now()]);
        }

        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === 200 && ! $request->is('superadmin*', 'payment-proofs/*', 'foto-saya', 'chat/*', 'up')) {
            $day = now()->toDateString();
            $newVisitor = $request->session()->get('visited_on') !== $day;
            $request->session()->put('visited_on', $day);

            DB::table('visit_stats')->insertOrIgnore(['day' => $day]);
            DB::table('visit_stats')->where('day', $day)->incrementEach(['views' => 1, 'visitors' => (int) $newVisitor]);
        }

        return $response;
    }
}
