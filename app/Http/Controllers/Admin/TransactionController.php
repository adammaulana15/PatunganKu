<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with('user')
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->search, fn ($q, $v) => $q->where(fn ($w) => $w
                ->whereLike('description', "%$v%")
                ->orWhereLike('category', "%$v%")
                ->orWhereLike('transaction_code', "%$v%")))
            ->when($request->from, fn ($q, $v) => $q->whereDate('transaction_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('transaction_date', '<=', $v))
            ->latest('transaction_date')->latest('id')->paginate(15)->withQueryString();

        return view('admin.transactions.index', ['transactions' => $transactions, 'balance' => Transaction::balance()]);
    }

    public function create()
    {
        return view('admin.transactions.create');
    }

    public function store(TransactionRequest $request)
    {
        $transaction = new Transaction($request->validated());
        $transaction->forceFill(['user_id' => $request->user()->id])->save();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi dicatat.');
    }

    public function edit(Transaction $transaction)
    {
        $this->ensureManual($transaction);

        return view('admin.transactions.edit', compact('transaction'));
    }

    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $this->ensureManual($transaction);
        $transaction->update($request->validated());

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->ensureManual($transaction);
        $transaction->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }

    private function ensureManual(Transaction $transaction): void
    {
        abort_if($transaction->dues_bill_id, 422, 'Transaksi iuran tidak dapat diubah atau dihapus.');
    }
}
