<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['setting' => OrganizationSetting::first()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_holder' => 'required|string|max:100',
            'default_amount' => 'required|integer|min:1',
            // Format dibatasi karena nilainya disisipkan ke CSS.
            'theme_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        OrganizationSetting::firstOrNew()->fill($data)->save();

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
