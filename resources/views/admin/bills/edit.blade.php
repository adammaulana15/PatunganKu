@extends('layouts.app')
@section('title', 'Edit Tagihan')
@section('content')
@include('partials.form', ['action' => route('admin.bills.update', $bill), 'method' => 'PUT', 'fields' => [['amount','Nominal','number',$bill->amount], ['due_date','Jatuh tempo','date',$bill->due_date->format('Y-m-d')]]])
@endsection
