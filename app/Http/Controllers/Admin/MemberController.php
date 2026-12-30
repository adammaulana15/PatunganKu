<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $members = Member::with('user')
            ->when($search, fn ($q) => $q->where(fn ($w) => $w
                ->whereLike('member_number', "%$search%")
                ->orWhereLike('nim', "%$search%")
                ->orWhereHas('user', fn ($u) => $u->whereLike('name', "%$search%"))))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(MemberRequest $request)
    {
        $data = $request->validated();
        DB::transaction(fn () => User::create($data)->member()->create($data));

        return redirect()->route('admin.members.index')->with('success', 'Anggota ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(MemberRequest $request, Member $member)
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        DB::transaction(function () use ($member, $data) {
            $member->user->update($data);
            $member->update($data);
        });

        return redirect()->route('admin.members.index')->with('success', 'Data anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        $hasHistory = $member->bills()
            ->where(fn ($q) => $q->where('status', '!=', 'unpaid')->orWhereHas('verifications'))
            ->exists();

        if ($hasHistory) {
            $member->update(['status' => 'inactive']);

            return back()->with('success', 'Anggota memiliki riwayat keuangan sehingga hanya dinonaktifkan.');
        }

        $member->user->delete();

        return back()->with('success', 'Anggota dihapus.');
    }
}
