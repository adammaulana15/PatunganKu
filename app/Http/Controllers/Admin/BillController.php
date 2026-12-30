<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesBill;
use App\Models\DuesType;
use App\Models\Member;
use App\Models\OrganizationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BillController extends Controller
{
    public function index()
    {
        return view('admin.bills.index', ['types' => DuesType::withSummary()->get()]);
    }

    public function create()
    {
        return view('admin.bills.create', [
            'members' => Member::with('user')->where('status', 'active')->get(),
            'defaultAmount' => OrganizationSetting::value('default_amount'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('dues_types')->where('organization_id', $request->user()->organization_id)],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'frequency' => ['required', 'in:daily,weekly,monthly,once'],
            'due_date' => ['required', 'date'],
            'member_id' => ['nullable', Rule::exists('members', 'id')->where('organization_id', $request->user()->organization_id)],
        ]);

        [$type, $count] = DB::transaction(function () use ($data) {
            $type = DuesType::create($data);

            return [$type, $type->billMembers($data['due_date'], $data['member_id'] ?? null)];
        });

        return redirect()->route('admin.dues.show', $type)->with('success', "Iuran dibuat, $count anggota ditagih.");
    }

    public function edit(DuesBill $bill)
    {
        return view('admin.bills.edit', compact('bill'));
    }

    public function update(Request $request, DuesBill $bill)
    {
        abort_unless($bill->status === 'unpaid', 422, 'Hanya tagihan belum dibayar yang dapat diubah.');

        $bill->update($request->validate([
            'amount' => 'required|integer|min:1|max:100000000',
            'due_date' => 'required|date',
        ]));

        return redirect()->route('admin.dues.show', $bill->dues_type_id)->with('success', 'Tagihan diperbarui.');
    }

    public function destroy(DuesBill $bill)
    {
        abort_unless($bill->status === 'unpaid', 422, 'Hanya tagihan belum dibayar yang dapat dihapus.');
        $bill->delete();

        return back()->with('success', 'Tagihan dihapus.');
    }
}
