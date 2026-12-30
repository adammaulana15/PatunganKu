<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DuesTypeController extends Controller
{
    public function show(Request $request, DuesType $type)
    {
        $bills = $type->bills()->with('member.user')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('year')->orderByDesc('month')->paginate(20)->withQueryString();

        return view('admin.bills.show', compact('type', 'bills'));
    }

    public function edit(DuesType $type)
    {
        return view('admin.bills.type', compact('type'));
    }

    public function update(Request $request, DuesType $type)
    {
        $wasActive = $type->is_active;
        $type->fill($request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('dues_types')->where('organization_id', $type->organization_id)->ignore($type->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'is_active' => ['sometimes', 'boolean'],
        ]));

        // Masa jeda tidak ditagihkan saat iuran diaktifkan kembali.
        if (! $wasActive && $type->is_active && $type->isAutomatic()) {
            $type->generated_until = today()->subDays($type->frequency === 'daily' ? 1 : 7);
        }
        $type->save();

        return redirect()->route('admin.dues.show', $type)->with('success', 'Iuran diperbarui. Nominal baru berlaku untuk tagihan berikutnya.');
    }

    public function generate(Request $request, DuesType $type)
    {
        $data = $request->validate(['due_date' => 'required|date']);
        $count = $type->billMembers($data['due_date']);

        return back()->with('success', "$count tagihan baru dibuat.");
    }

    public function destroy(DuesType $type)
    {
        $used = $type->bills()->where(fn ($q) => $q->where('status', '!=', 'unpaid')->orWhereHas('verifications'))->exists();

        if ($used) {
            return back()->withErrors(['type' => 'Iuran yang sudah memiliki pembayaran tidak dapat dihapus.']);
        }
        $type->delete();

        return redirect()->route('admin.bills.index')->with('success', 'Iuran dihapus.');
    }
}
