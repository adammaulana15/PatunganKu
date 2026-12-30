@extends('layouts.app')
@section('title', 'Buat Iuran')
@section('content')
@include('partials.form', ['action' => route('admin.bills.store'), 'button' => 'Buat dan tagih', 'fields' => [
['name','Nama iuran (contoh: Iuran Kas, Kaos)','text'], ['description','Keterangan (opsional)','text'], ['amount','Nominal per orang','number',$defaultAmount],
['frequency','Jenis','select','monthly',['monthly'=>'Bulanan','once'=>'Sekali bayar']], ['due_date','Jatuh tempo','date',now()->endOfMonth()->format('Y-m-d')],
['member_id','Ditagihkan kepada','select',null,['' => 'Seluruh anggota aktif'] + $members->pluck('user.name','id')->all()]]])
@endsection
