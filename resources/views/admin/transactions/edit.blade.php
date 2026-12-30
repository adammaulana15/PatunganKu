@extends('layouts.app')
@section('title', 'Edit Transaksi')
@section('content')
@include('partials.tx-fields', ['action' => route('admin.transactions.update', $transaction), 'method' => 'PUT'])
@endsection
