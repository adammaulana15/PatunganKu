@extends('layouts.app')
@section('title', 'Ubah Iuran')
@section('content')
@include('partials.form', ['action' => route('admin.dues.update', $type), 'method' => 'PUT', 'fields' => [['name','Nama iuran','text',$type->name], ['description','Keterangan','text',$type->description], ['amount','Nominal per orang','number',$type->amount], ['is_active','Tagihan otomatis (harian/mingguan)','select',(int) $type->is_active,[1=>'Aktif',0=>'Dihentikan']]]])
@endsection
