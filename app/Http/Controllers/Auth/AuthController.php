<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OrganizationSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['join_code' => strtoupper(trim((string) $request->input('join_code')))]);

        $data = $request->validate([
            'type' => 'required|in:create,join',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'organization_name' => 'required_if:type,create|nullable|string|max:255',
            'join_code' => 'exclude_unless:type,join|required|exists:organization_settings,join_code',
            'nim' => 'nullable|string|max:30',
            'class_or_division' => 'required_if:type,join|nullable|string|max:100',
            'whatsapp' => ['required_if:type,join', 'nullable', 'regex:/^[0-9+]{9,20}$/'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $creating = $data['type'] === 'create';
            $organization = $creating
                ? OrganizationSetting::create([
                    'name' => $data['organization_name'],
                    'bank_name' => '-',
                    'account_number' => '-',
                    'account_holder' => $data['name'],
                    'default_amount' => 20000,
                ])
                : OrganizationSetting::where('join_code', $data['join_code'])->firstOrFail();

            $user = new User($data);
            // Peran admin hanya untuk pembuat UKM baru.
            $user->forceFill(['role' => $creating ? 'admin' : 'member', 'organization_id' => $organization->id])->save();

            if (! $creating) {
                Auth::setUser($user);
                $user->member()->create($data + [
                    'member_number' => 'REG-'.str_pad($user->id, 5, '0', STR_PAD_LEFT),
                    'join_date' => now()->toDateString(),
                    'status' => 'active',
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
