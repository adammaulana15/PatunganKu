@extends('layouts.app')
@section('title', 'Transaksi Kas')
@section('content')
<p>Saldo kas: <b>@rp($balance)</b> <a class="btn btn-primary ms-2" href="{{ route('admin.transactions.create') }}">Tambah transaksi</a></p>
<form class="d-flex flex-wrap gap-2 mb-3">
<input class="form-control w-auto" name="search" placeholder="Cari" value="{{ request('search') }}">
<select class="form-select w-auto" name="type"><option value="">Semua jenis</option><option value="income" @selected(request('type')==='income')>Pemasukan</option><option value="expense" @selected(request('type')==='expense')>Pengeluaran</option></select>
<input class="form-control w-auto" type="date" name="from" value="{{ request('from') }}"><input class="form-control w-auto" type="date" name="to" value="{{ request('to') }}">
<button class="btn btn-outline-secondary">Filter</button></form>
@include('partials.tx', ['rows' => $transactions, 'actions' => true]) {{ $transactions->links() }}
@endsection
