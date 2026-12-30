@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')
@include('partials.tx-fields', ['action' => route('admin.transactions.store')])
@endsection
