@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
$org = \App\Models\OrganizationSetting::first();
$percent = $monthBillCount ? round($monthPaidCount / $monthBillCount * 100) : 0;
@endphp
<div class="row g-4 mb-4">
  <div class="col-xl-7"><div class="book h-100">
    <div class="d-flex justify-content-between"><span>Halo, {{ auth()->user()->name }}. Saldo kas saat ini:</span>
      <button type="button" class="btn btn-sm btn-light" id="eye" aria-label="Tampilkan atau sembunyikan saldo"><i data-lucide="eye"></i></button></div>
    <div class="num" id="saldo">@rp($balance)</div>
    <div class="mt-2">Iuran bulan ini: <b>{{ $monthPaidCount }} dari {{ $monthBillCount }}</b> sudah lunas</div>
    <div class="progress my-2" role="progressbar" aria-valuenow="{{ $percent }}" style="height:10px"><div class="progress-bar bg-success" style="width:{{ $percent }}%"></div></div>
    <div class="d-flex flex-wrap gap-2 mt-3">
      <a class="btn btn-primary" href="{{ route('admin.bills.create') }}">Buat iuran</a>
      <a class="btn btn-outline-dark" href="{{ route('admin.transactions.create') }}">Catat transaksi</a>
      <a class="btn btn-outline-dark" href="{{ route('admin.reports.index') }}">Lihat laporan</a>
    </div>
  </div></div>
  <div class="col-xl-5"><div class="card card-body h-100">
    <h2 class="h5">Yang perlu dikerjakan</h2>
    @if ($pendingCount)<a class="alert alert-warning mb-2 text-decoration-none" href="{{ route('admin.payments.index', ['status' => 'pending']) }}">Periksa <b>{{ $pendingCount }}</b> bukti transfer &rarr;</a>@endif
    @if ($org?->bank_name === '-')<a class="alert alert-info mb-2 text-decoration-none" href="{{ route('admin.settings.edit') }}">Isi rekening organisasi &rarr;</a>@endif
    @if (!$monthBillCount)<a class="alert alert-info mb-2 text-decoration-none" href="{{ route('admin.bills.index') }}">Buat tagihan bulan ini &rarr;</a>@endif
    @if (!$pendingCount && $monthBillCount && $org?->bank_name !== '-')<p class="text-success">Semua beres. Tidak ada yang menunggu.</p>@endif
    <div class="mt-auto pt-2">Kode gabung anggota
      <div class="input-group"><input class="form-control fw-bold fs-5" id="code" value="{{ $org?->join_code }}" readonly><button type="button" class="btn btn-primary" id="copy">Salin</button></div></div>
  </div></div>
</div>
<div class="row g-3 mb-4">
@foreach ([['Total anggota', $totalMembers, 'admin.members.index', [], 'users', 'g'], ['Masuk bulan ini', 'Rp '.number_format($monthIncome,0,',','.'), 'admin.transactions.index', ['type'=>'income'], 'trending-up', 'g'], ['Keluar bulan ini', 'Rp '.number_format($monthExpense,0,',','.'), 'admin.transactions.index', ['type'=>'expense'], 'trending-down', 'c'], ['Belum dibayar', 'Rp '.number_format($unpaidTotal,0,',','.'), 'admin.bills.index', ['status'=>'unpaid'], 'receipt', 'c'], ['Menunggu konfirmasi', $pendingCount, 'admin.payments.index', ['status'=>'pending'], 'clock', 'y']] as [$label, $value, $route, $query, $icon, $tone])
  <div class="col-sm-6 col-lg-4 col-xxl"><a class="card card-body tile" href="{{ route($route, $query) }}"><span class="ico ico-{{ $tone }}"><i data-lucide="{{ $icon }}"></i></span><small class="text-secondary">{{ $label }}</small><span class="num">{{ $value }}</span></a></div>
@endforeach
</div>
<div class="card card-body mb-4">
  <div class="d-flex justify-content-between flex-wrap gap-2"><h2 class="h5">Uang masuk dan keluar, 6 bulan</h2>
    <button type="button" class="btn btn-sm btn-outline-dark" id="type">Ganti bentuk grafik</button></div>
  <div style="height:260px"><canvas id="chart"></canvas></div>
</div>
<div class="nav gap-2 mb-3 tabs">
  <button type="button" class="btn btn-outline-dark active" data-bs-toggle="tab" data-bs-target="#due">Belum bayar</button>
  <button type="button" class="btn btn-outline-dark" data-bs-toggle="tab" data-bs-target="#pay">Pembayaran terbaru</button>
  <button type="button" class="btn btn-outline-dark" data-bs-toggle="tab" data-bs-target="#trx">Transaksi terbaru</button>
</div>
<div class="tab-content">
  <div class="tab-pane active" id="due">
    @forelse ($unpaidBills as $bill)
    @php
    $phone = preg_replace('/^0/', '62', ltrim($bill->member->whatsapp, '+'));
    $text = "Halo {$bill->member->user->name}, {$bill->type?->name} ({$bill->periodLabel()}) belum dibayar. Mohon segera diselesaikan. Terima kasih.";
    @endphp
    <div class="card card-body mb-2 flex-row justify-content-between align-items-center flex-wrap gap-2">
      <span><b>{{ $bill->member->user->name }}</b><br><small>{{ $bill->type?->name }} &middot; {{ $bill->periodLabel() }} &middot; @rp($bill->amount)</small></span>
      <a class="btn btn-sm btn-primary" target="_blank" rel="noopener" href="https://wa.me/{{ $phone }}?text={{ rawurlencode($text) }}">Ingatkan via WhatsApp</a>
    </div>
    @empty <p class="text-secondary">Tidak ada tunggakan.</p>
    @endforelse
  </div>
  <div class="tab-pane" id="pay">@include('partials.bills', ['rows' => $recentPayments, 'mode' => 'payment'])</div>
  <div class="tab-pane" id="trx">@include('partials.tx', ['rows' => $recentTransactions])</div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/chart.umd.js') }}"></script>
<script>
const data = {{ Js::from($chart) }};
const chart = new Chart(document.getElementById('chart'), {type: 'bar', data: {labels: data.map(d => d.label), datasets: [
  {label: 'Pemasukan', data: data.map(d => d.income), backgroundColor: '#0E8F66', borderColor: '#0E8F66', borderRadius: 8, maxBarThickness: 28},
  {label: 'Pengeluaran', data: data.map(d => d.expense), backgroundColor: '#E5604D', borderColor: '#E5604D', borderRadius: 8, maxBarThickness: 28}]},
  options: {maintainAspectRatio: false, scales: {x: {grid: {display: false}}, y: {ticks: {callback: v => 'Rp ' + v.toLocaleString('id-ID')}}}}});
document.getElementById('type').onclick = () => { chart.config.type = chart.config.type === 'bar' ? 'line' : 'bar'; chart.update(); };
const saldo = document.getElementById('saldo'), real = saldo.textContent;
document.getElementById('eye').onclick = () => saldo.textContent = saldo.textContent === real ? 'Rp ••••••' : real;
document.getElementById('copy').onclick = e => {
  const code = document.getElementById('code'); code.select(); document.execCommand('copy'); e.target.textContent = 'Tersalin';
};
</script>
@endpush
