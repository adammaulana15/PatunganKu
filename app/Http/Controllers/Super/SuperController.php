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
        $days = collect(range(13, 0))->map(fn (int $i) => today()->subDays($i));
        $visits = DB::table('visit_stats')->where('day', '>=', today()->subDays(13)->toDateString())->get()
            ->keyBy(fn ($v) => substr((string) $v->day, 0, 10));

        return view('super.dashboard', [
            'stats' => [
                ['Total akun', User::count(), 'users', 'g', []],
                ['Kelompok', OrganizationSetting::count(), 'building-2', 'g', null],
                ['Online sekarang', User::where('last_seen_at', '>=', now()->subMinutes(5))->count(), 'wifi', 'g', []],
                ['Daftar 7 hari terakhir', User::where('created_at', '>=', now()->subDays(7))->count(), 'user-plus', 'y', []],
                ['Aktif 7 hari', User::where('last_seen_at', '>=', now()->subDays(7))->count(), 'activity', 'y', []],
                ['Tidak aktif 30 hari', User::where('last_seen_at', '<', now()->subDays(30))->count(), 'moon', 'c', ['offline' => 30]],
                ['Halaman dibuka', (int) DB::table('visit_stats')->sum('views'), 'mouse-pointer-click', 'y', null],
                ['Bukti transfer (MB)', round(DB::table('payment_proofs')->selectRaw('sum(length(content)) as total')->value('total') / 1048576, 2), 'hard-drive', 'c', null],
            ],
            'chart' => [
                'labels' => $days->map->format('d/m'),
                'signups' => $days->map(fn ($d) => User::whereDate('created_at', $d)->count()),
                'visitors' => $days->map(fn ($d) => (int) ($visits->get($d->toDateString())->visitors ?? 0)),
                'views' => $days->map(fn ($d) => (int) ($visits->get($d->toDateString())->views ?? 0)),
                'roles' => [User::where('role', 'admin')->count(), User::where('role', 'member')->count()],
            ],
            'expiring' => OrganizationSetting::where('expires_at', '<=', now()->addDays(30))->orderBy('expires_at')->limit(5)->get(),
            'recent' => User::whereNotNull('last_seen_at')->orderByDesc('last_seen_at')->limit(6)->get(),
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

        return view('super.users', [
            'users' => $users,
            'groups' => OrganizationSetting::whereKey($users->pluck('organization_id'))->get()->keyBy('id'),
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
