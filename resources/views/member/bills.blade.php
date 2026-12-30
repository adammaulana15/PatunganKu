@extends('layouts.app')
@section('title', 'Tagihan Iuran Saya')
@section('content')
<div class="alert alert-info">Transfer ke {{ $setting?->bank_name }} {{ $setting?->account_number }} a.n. {{ $setting?->account_holder }}</div>
<div class="row g-3">
@forelse ($groups as $bills)
@php($type = $bills->first()->type)
@php($due = $bills->where('status', 'unpaid')->sum('amount'))
<div class="col-12"><details class="card card-body">
  <summary><b class="fs-5">{{ $type?->name }}</b>
    <span class="badge bg-{{ $due ? 'danger' : ($bills->contains('status', 'pending') ? 'warning text-dark' : 'success') }} ms-2">{{ $due ? 'Belum dibayar Rp '.number_format($due,0,',','.') : ($bills->contains('status', 'pending') ? 'Menunggu konfirmasi' : 'Lunas') }}</span>
    <small class="d-block text-secondary">{{ $type?->description }} Ketuk untuk melihat rincian.</small></summary>
  <div class="mt-3">@include('partials.bills', ['rows' => $bills, 'mode' => 'member'])</div>
</details></div>
@empty <p class="text-secondary">Belum ada tagihan.</p>
@endforelse
</div>
@endsection
