@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('content')
<div class="card card-body mb-3"><h2 class="h5">{{ $bill->member->user->name }} - {{ $bill->type?->name }} ({{ $bill->periodLabel() }})</h2>
<p>Tagihan: <b>@rp($bill->amount)</b><br>Ditransfer: <b>@rp($bill->transfer_amount)</b><br>Tanggal bayar: {{ $bill->payment_date?->format('d-m-Y') ?? '-' }}<br>Status: {{ $bill->statusLabel() }}</p>
@if ($bill->payment_proof)<a class="btn btn-outline-secondary mb-3" target="_blank" href="{{ route('payment-proofs.show', $bill) }}">Lihat bukti transfer</a>@endif
@if ($bill->status === 'pending')
<form method="post" action="{{ route('admin.payments.approve', $bill) }}" data-confirm="Konfirmasi pembayaran?">@csrf<button class="btn btn-primary mb-3">Konfirmasi</button></form>
<form method="post" action="{{ route('admin.payments.reject', $bill) }}" data-confirm="Tolak pembayaran?">@csrf<input class="form-control mb-2" name="reason" placeholder="Alasan penolakan" required><button class="btn btn-danger">Tolak</button></form>
@endif</div>
<div class="card card-body"><h2 class="h6">Riwayat verifikasi</h2>
@forelse ($bill->verifications as $v)<div>{{ $v->created_at->format('d-m-Y H:i') }} - {{ $v->action === 'approved' ? 'Disetujui' : 'Ditolak' }} oleh {{ $v->user->name }} {{ $v->reason }}</div>
@empty <span class="text-secondary">Belum ada riwayat.</span> @endforelse</div>
@endsection
