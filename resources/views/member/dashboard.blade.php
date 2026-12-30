@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php($names = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'])
<div class="book mb-4">
  <div>Halo, {{ auth()->user()->name }}.</div>
  @if ($nextBill)
    <h2 class="mt-2">Ada iuran yang belum dibayar</h2>
    <div class="num">@rp($unpaidTotal)</div>
    <p>Paling lama: {{ $nextBill->type?->name }} ({{ $nextBill->periodLabel() }}), jatuh tempo {{ $nextBill->due_date->format('d-m-Y') }}.</p>
    @if ($nextBill->rejection_reason)<p class="text-danger">Bukti sebelumnya ditolak: {{ $nextBill->rejection_reason }}</p>@endif
    <a class="btn btn-primary btn-lg" href="{{ route('member.pay.form', $nextBill) }}">Bayar sekarang</a>
  @elseif ($pendingCount)
    <h2 class="mt-2">Bukti sedang diperiksa</h2><p>{{ $pendingCount }} pembayaran menunggu konfirmasi bendahara.</p>
  @else
    <h2 class="mt-2">Tidak ada tagihan tertunggak</h2><p>Terima kasih, pembayaran Anda sudah rapi.</p>
  @endif
</div>
<h2 class="h5">Kartu iuran</h2>
<p class="text-secondary mb-1">Ketuk bulan untuk melihat rinciannya.</p>
<div class="stamps">
  @forelse ($timeline as $bill)
  <button type="button" class="stamp {{ $bill->status }}" data-info="{{ $bill->type?->name }}, {{ $names[$bill->month] }} {{ $bill->year }}: Rp {{ number_format($bill->amount,0,',','.') }} - {{ $bill->statusLabel() }}">
    {{ $bill->type?->name }}<br>{{ $names[$bill->month] }} {{ $bill->year }}<br><small>{{ $bill->status === 'paid' ? 'LUNAS' : ($bill->status === 'pending' ? 'DICEK' : 'BELUM') }}</small></button>
  @empty <p class="text-secondary">Belum ada tagihan dari bendahara.</p>
  @endforelse
</div>
<p class="fw-semibold" id="info" aria-live="polite"></p>
<div class="row g-3">
@foreach ([['Saldo kas organisasi', 'Rp '.number_format($balance,0,',','.'), 'member.transparency', 'Lihat penggunaan kas'], ['Menunggu konfirmasi', $pendingCount, 'member.history', 'Lihat riwayat'], ['Tagihan saya', 'Rp '.number_format($unpaidTotal,0,',','.'), 'member.bills', 'Lihat semua tagihan']] as [$label, $value, $route, $action])
  <div class="col-md-4"><a class="card card-body tile" href="{{ route($route) }}"><small class="text-secondary">{{ $label }}</small><span class="num">{{ $value }}</span><span class="text-success">{{ $action }} &rarr;</span></a></div>
@endforeach
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.stamp').forEach(s => s.onclick = () => {
  document.querySelectorAll('.stamp').forEach(x => x.classList.toggle('on', x === s));
  document.getElementById('info').textContent = s.dataset.info;
});
</script>
@endpush
