@extends('layouts.app')
@section('title', 'Transparansi Kas')
@section('content')
@include('partials.stats', ['stats' => ['Total pemasukan' => 'Rp '.number_format($income,0,',','.'), 'Total pengeluaran' => 'Rp '.number_format($expense,0,',','.'), 'Saldo kas' => 'Rp '.number_format($balance,0,',','.')]])
@include('partials.tx', ['rows' => $transactions]) {{ $transactions->links() }}
@endsection
