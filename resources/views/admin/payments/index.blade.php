@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('content')
@include('partials.bill-filter')
@include('partials.bills', ['rows' => $bills, 'mode' => 'payment']) {{ $bills->links() }}
@endsection
