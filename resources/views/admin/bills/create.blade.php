@extends('layouts.app')
@section('title', 'Buat Iuran')
@section('content')
@include('partials.form', ['action' => route('admin.bills.store'), 'button' => 'Buat dan tagih', 'fields' => [
['name','Nama iuran (contoh: Iuran Kas, Kaos)','text'], ['description','Keterangan (opsional)','text'], ['amount','Nominal per orang','number',$defaultAmount],
['frequency','Jenis','select','monthly',\App\Models\DuesType::FREQUENCIES], ['due_date','Jatuh tempo pertama (harian/mingguan: pilih tanggal mulai)','date',date('Y-m-d')],
['member_id','Ditagihkan kepada','select',null,['' => 'Seluruh anggota aktif'] + $members->pluck('user.name','id')->all()]]])
@endsection
