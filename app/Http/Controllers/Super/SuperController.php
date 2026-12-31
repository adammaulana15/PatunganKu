<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\DuesType;
use App\Models\Member;
use App\Models\OrganizationSetting;
use App\Models\Transaction;
use App\Models\User;
use App\Services\OrganizationPurger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperController extends Controller
{
    public function loginForm()
    {
        return view('super.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['id' => 'required|string', 'password' => 'required|string']);
        $id = (string) config('superadmin.id');
        $hash = (string) config('superadmin.password_hash');

        if ($id === '' || $hash === '' || ! hash_equals($id, $data['id']) || ! password_verify($data['password'], $hash)) {
            return back()->withErrors(['id' => 'ID atau password salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('super_seen', now()->timestamp);

        return redirect()->route('super.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('super_seen');

        return redirect()->route('super.login');
    }

    public function dashboard()
    {
        return view('super.dashboard', [
            'users' => User::count(),
            'groups' => OrganizationSetting::count(),
            'online' => User::where('last_seen_at', '>=', now()->subMinutes(5))->count(),
            'proofMb' => round(DB::table('payment_proofs')->selectRaw('sum(length(content)) as total')->value('total') / 1048576, 2),
            'visits' => DB::table('visit_stats')->orderByDesc('day')->limit(14)->get(),
            'totalViews' => DB::table('visit_stats')->sum('views'),
        ]);
    }

    public function users(Request $request)
    {
        $days = (int) $request->query('offline');
        $search = $request->string('search')->toString();
        $role = $request->query('role');
        $users = User::with('member')
            ->when($search, fn ($q) => $q->where(fn ($w) => $w->whereLike('name', "%$search%")->orWhereLike('email', "%$search%")
                ->orWhereHas('member', fn ($m) => $m->whereLike('whatsapp', "%$search%")->orWhereLike('nim', "%$search%"))))
            ->when(in_array($role, ['admin', 'member'], true), fn ($q) => $q->where('role', $role))
            ->when($days > 0, fn ($q) => $q->where(fn ($w) => $w->where('last_seen_at', '<', now()->subDays($days))
                ->orWhere(fn ($n) => $n->whereNull('last_seen_at')->where('created_at', '<', now()->subDays($days)))))
            ->latest()->paginate(20)->withQueryString();

        $signups = collect(range(13, 0))->map(function (int $i) {
            $day = today()->subDays($i);

            return ['label' => $day->format('d/m'), 'total' => User::whereDate('created_at', $day)->count()];
        });

        return view('super.users', [
            'users' => $users,
            'groups' => OrganizationSetting::whereKey($users->pluck('organization_id'))->get()->keyBy('id'),
            'signups' => $signups,
            'admins' => User::where('role', 'admin')->count(),
            'members' => User::where('role', 'member')->count(),
            'stats' => [
                'Total akun' => User::count(),
                'Online sekarang' => User::where('last_seen_at', '>=', now()->subMinutes(5))->count(),
                'Aktif 7 hari' => User::where('last_seen_at', '>=', now()->subDays(7))->count(),
                'Daftar 7 hari terakhir' => User::where('created_at', '>=', now()->subDays(7))->count(),
                'Tidak aktif 30 hari' => User::where('last_seen_at', '<', now()->subDays(30))->count(),
                'Belum tercatat aktif' => User::whereNull('last_seen_at')->count(),
            ],
        ]);
    }

    public function destroyUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->withErrors(['user' => 'Akun pengelola hanya dapat dihapus bersama kelompoknya.']);
        }

        DB::transaction(function () use ($user) {
            // Pemasukan tetap tercatat agar saldo kelompok tidak berubah.
            $bills = DB::table('dues_bills')->whereIn('member_id', Member::where('user_id', $user->id)->pluck('id'))->pluck('id');
            Transaction::whereIn('dues_bill_id', $bills)->update(['dues_bill_id' => null]);
            $user->delete();
        });

        return back()->with('success', 'Akun dihapus.');
    }

    public function groups()
    {
        $groups = OrganizationSetting::orderBy('name')->paginate(20);
        $stats = User::whereIn('organization_id', $groups->pluck('id'))
            ->selectRaw('organization_id, count(*) as total, max(last_seen_at) as seen')
            ->groupBy('organization_id')->get()->keyBy('organization_id');

        return view('super.groups', compact('groups', 'stats'));
    }

    public function group(int $id)
    {
        $group = OrganizationSetting::findOrFail($id);

        return view('super.group', [
            'group' => $group,
            'users' => User::where('organization_id', $id)->orderByDesc('last_seen_at')->get(),
            'types' => DuesType::where('organization_id', $id)->withSummary()->get(),
            'transactions' => Transaction::where('organization_id', $id)->latest('id')->limit(20)->get(),
            'balance' => Transaction::where('organization_id', $id)->where('type', 'income')->sum('amount')
                - Transaction::where('organization_id', $id)->where('type', 'expense')->sum('amount'),
        ]);
    }

    public function extend(int $id)
    {
        $group = OrganizationSetting::findOrFail($id);
        $group->forceFill(['expires_at' => $group->expires_at->max(now())->addMonthsNoOverflow(6)])->save();

        return back()->with('success', 'Masa aktif diperpanjang 6 bulan.');
    }

    public function destroyGroup(Request $request, int $id, OrganizationPurger $purger)
    {
        $group = OrganizationSetting::findOrFail($id);

        if ($request->input('confirm') !== $group->join_code) {
            return back()->withErrors(['confirm' => 'Kode kelompok tidak sesuai.']);
        }
        $purger->purge($id);

        return redirect()->route('super.groups')->with('success', 'Kelompok beserta seluruh datanya dihapus.');
    }
}
