<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DuesBill;
use App\Models\DuesType;
use App\Models\OrganizationSetting;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.reports.index', $this->data($request) + [
            'paidBills' => DuesBill::with('member.user')->where('status', 'paid')->latest('verified_at')->get(),
            'arrears' => DuesBill::with('member.user')->where('status', 'unpaid')->orderBy('due_date')->get(),
        ]);
    }

    public function pdf(Request $request)
    {
        return Pdf::loadView('reports.pdf', $this->data($request))->download('laporan-kas.pdf');
    }

    public function csv(Request $request)
    {
        $rows = $this->data($request)['transactions'];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            fputcsv($out, ['Tanggal', 'Kategori', 'Keterangan', 'Jenis', 'Nominal'], ';', '"', '');
            // Mencegah teks dijalankan sebagai rumus oleh Excel.
            $safe = fn (string $v) => preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;
            foreach ($rows as $t) {
                fputcsv($out, [
                    $t->transaction_date->format('d-m-Y'),
                    $safe($t->category),
                    $safe($t->description),
                    $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $t->amount,
                ], ';', '"', '');
            }
            fclose($out);
        }, 'laporan-kas.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function data(Request $request): array
    {
        $request->validate([
            'period' => 'nullable|in:today,week,month,year,custom',
            'type' => 'nullable|in:income,expense',
            'from' => 'required_if:period,custom|nullable|date',
            'to' => 'required_if:period,custom|nullable|date|after_or_equal:from',
        ]);

        [$from, $to] = match ($request->input('period', 'month')) {
            'today' => [now(), now()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            'custom' => [$request->date('from'), $request->date('to')],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };

        $transactions = Transaction::whereDate('transaction_date', '>=', $from->toDateString())
            ->whereDate('transaction_date', '<=', $to->toDateString())
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->orderBy('transaction_date')->get();

        return [
            'transactions' => $transactions,
            'from' => $from,
            'to' => $to,
            'income' => $transactions->where('type', 'income')->sum('amount'),
            'expense' => $transactions->where('type', 'expense')->sum('amount'),
            'balance' => Transaction::balance(),
            'organization' => OrganizationSetting::first(),
            'summary' => DuesType::withSummary()->get(),
        ];
    }
}
