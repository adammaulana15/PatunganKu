<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\DuesBill;
use App\Models\OrganizationSetting;
use App\Models\Transaction;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class MemberAreaController extends Controller
{
    public function dashboard(Request $request)
    {
        $member = $request->user()->member;

        return view('member.dashboard', [
            'member' => $member,
            'unpaidTotal' => $member->bills()->where('status', 'unpaid')->sum('amount'),
            'pendingCount' => $member->bills()->where('status', 'pending')->count(),
            'balance' => Transaction::balance(),
            'timeline' => $member->bills()->orderByDesc('year')->orderByDesc('month')->take(12)->get()->reverse()->values(),
            'nextBill' => $member->bills()->where('status', 'unpaid')->orderBy('due_date')->first(),
        ]);
    }

    public function profile(Request $request)
    {
        return view('member.profile', ['user' => $request->user()->load('member')]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'nim' => 'nullable|string|max:30',
            'class_or_division' => 'required|string|max:100',
            'whatsapp' => ['required', 'regex:/^[0-9+]{9,20}$/'],
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $request->user()->update($data);
        $request->user()->member->update($data);

        return back()->with('success', 'Profil diperbarui.');
    }

    public function bills(Request $request)
    {
        return view('member.bills', [
            'groups' => $request->user()->member->bills()->orderByDesc('year')->orderByDesc('month')->get()->groupBy('dues_type_id'),
            'setting' => OrganizationSetting::first(),
        ]);
    }

    public function history(Request $request)
    {
        $bills = $request->user()->member->bills()->with('verifications')
            ->whereNotNull('payment_date')->latest('payment_date')->paginate(12);

        return view('member.history', compact('bills'));
    }

    public function transparency()
    {
        return view('member.transparency', [
            'income' => Transaction::where('type', 'income')->sum('amount'),
            'expense' => Transaction::where('type', 'expense')->sum('amount'),
            'balance' => Transaction::balance(),
            // Hanya kolom publik yang diambil.
            'transactions' => Transaction::select('id', 'transaction_date', 'type', 'description', 'amount')
                ->latest('transaction_date')->latest('id')->paginate(15),
        ]);
    }

    public function payForm(Request $request, DuesBill $bill)
    {
        $this->ensureOwner($request, $bill);
        abort_unless($bill->status === 'unpaid', 422, 'Tagihan sedang diproses atau sudah lunas.');

        return view('member.pay', ['bill' => $bill, 'setting' => OrganizationSetting::first()]);
    }

    public function pay(Request $request, DuesBill $bill, PaymentService $payments)
    {
        $this->ensureOwner($request, $bill);

        $data = $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|mimetypes:image/jpeg,image/png,application/pdf|max:2048',
            'payment_date' => 'required|date|before_or_equal:today',
            'transfer_amount' => 'required|integer|min:1|max:100000000',
        ]);

        $payments->submit($bill, $request->file('proof'), $data);

        return redirect()->route('member.bills')->with('success', 'Bukti terkirim, menunggu konfirmasi.');
    }

    private function ensureOwner(Request $request, DuesBill $bill): void
    {
        abort_unless($bill->member_id === $request->user()->member?->id, 403);
    }
}
