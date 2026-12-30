<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesBill;
use App\Models\Member;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $thisMonth = fn (string $type) => Transaction::where('type', $type)
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        $chart = collect(range(5, 0))->map(function (int $i) {
            $month = now()->startOfMonth()->subMonths($i);
            $sum = fn (string $type) => (int) Transaction::where('type', $type)
                ->whereYear('transaction_date', $month->year)
                ->whereMonth('transaction_date', $month->month)
                ->sum('amount');

            return ['label' => $month->format('m/Y'), 'income' => $sum('income'), 'expense' => $sum('expense')];
        });

        return view('admin.dashboard', [
            'totalMembers' => Member::count(),
            'monthIncome' => $thisMonth('income'),
            'monthExpense' => $thisMonth('expense'),
            'balance' => Transaction::balance(),
            'unpaidTotal' => DuesBill::where('status', 'unpaid')->sum('amount'),
            'pendingCount' => DuesBill::where('status', 'pending')->count(),
            'chart' => $chart,
            'monthBillCount' => DuesBill::where('month', now()->month)->where('year', now()->year)->count(),
            'monthPaidCount' => DuesBill::where('month', now()->month)->where('year', now()->year)->where('status', 'paid')->count(),
            'recentPayments' => DuesBill::with('member.user')->whereNotNull('payment_date')->latest('updated_at')->take(5)->get(),
            'recentTransactions' => Transaction::latest()->take(5)->get(),
            'unpaidBills' => DuesBill::with('member.user')->where('status', 'unpaid')->orderBy('due_date')->take(5)->get(),
        ]);
    }
}
