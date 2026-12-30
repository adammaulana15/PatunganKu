@extends('layouts.app')
@section('title', 'Laporan Keuangan')
@section('content')
<form class="d-flex flex-wrap gap-2 mb-3">
<select class="form-select w-auto" name="period">@foreach (['today'=>'Hari ini','week'=>'Minggu ini','month'=>'Bulan ini','year'=>'Tahun ini','custom'=>'Rentang khusus'] as $k => $v)<option value="{{ $k }}" @selected(request('period','month')===$k)>{{ $v }}</option>@endforeach</select>
<select class="form-select w-auto" name="type"><option value="">Semua transaksi</option><option value="income" @selected(request('type')==='income')>Pemasukan</option><option value="expense" @selected(request('type')==='expense')>Pengeluaran</option></select>
<input class="form-control w-auto" type="date" name="from" value="{{ request('from') }}"><input class="form-control w-auto" type="date" name="to" value="{{ request('to') }}">
<button class="btn btn-primary">Tampilkan</button>
<button class="btn btn-outline-danger" formaction="{{ route('admin.reports.pdf') }}">PDF</button>
<button class="btn btn-outline-success" formaction="{{ route('admin.reports.csv') }}">CSV</button></form>
@include('partials.stats', ['stats' => ['Pemasukan' => 'Rp '.number_format($income,0,',','.'), 'Pengeluaran' => 'Rp '.number_format($expense,0,',','.'), 'Saldo kas saat ini' => 'Rp '.number_format($balance,0,',','.')]])
@include('partials.tx', ['rows' => $transactions])
<h2 class="h6">Rekap per iuran (semua periode)</h2>
<div class="card table-responsive mb-3"><table class="table mb-0"><tr><th>Iuran</th><th>Lunas</th><th>Terkumpul</th><th>Belum terbayar</th></tr>
@forelse ($summary as $d)<tr><td>{{ $d->name }}</td><td>{{ $d->paid_count }} / {{ $d->bills_count }}</td><td>@rp($d->collected)</td><td>@rp($d->outstanding)</td></tr>
@empty <tr><td colspan="4">Belum ada iuran.</td></tr> @endforelse</table></div>
<h2 class="h6">Rekap pembayaran iuran (semua periode)</h2>@include('partials.bills', ['rows' => $paidBills])
<h2 class="h6">Rekap tunggakan (semua periode)</h2>@include('partials.bills', ['rows' => $arrears])
@endsection
