@extends('layouts.app')
@section('title', 'Upload Bukti Pembayaran')
@section('content')
<div class="alert alert-info">{{ $bill->type?->name }} ({{ $bill->periodLabel() }}): <b>@rp($bill->amount)</b><br>{{ $setting?->bank_name }} {{ $setting?->account_number }} a.n. {{ $setting?->account_holder }}</div>
@include('partials.form', ['action' => route('member.pay', $bill), 'button' => 'Kirim pembayaran', 'fields' => [['proof','Bukti (JPG, PNG, PDF; maks. 2 MB)','file'], ['payment_date','Tanggal pembayaran','date',date('Y-m-d')], ['transfer_amount','Nominal transfer','number',$bill->amount]]])
@endsection
