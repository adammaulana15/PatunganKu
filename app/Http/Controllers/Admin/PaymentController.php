<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesBill;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function index(Request $request)
    {
        $bills = DuesBill::with('member.user')
            ->whereNotNull('payment_date')
            ->when($request->type, fn ($q, $v) => $q->where('dues_type_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('updated_at')->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('bills'));
    }

    public function show(DuesBill $bill)
    {
        $bill->load('member.user', 'verifications.user');

        return view('admin.payments.show', compact('bill'));
    }

    public function approve(Request $request, DuesBill $bill)
    {
        $this->payments->approve($bill, $request->user());

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran dikonfirmasi.');
    }

    public function reject(Request $request, DuesBill $bill)
    {
        $data = $request->validate(['reason' => 'required|string|max:255']);
        $this->payments->reject($bill, $request->user(), $data['reason']);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran ditolak.');
    }
}
