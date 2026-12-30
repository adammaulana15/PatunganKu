@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')
@section('content')
@include('partials.bills', ['rows' => $bills, 'mode' => 'member']) {{ $bills->links() }}
@endsection
