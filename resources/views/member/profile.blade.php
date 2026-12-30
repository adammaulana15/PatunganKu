@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
@include('partials.form', ['action' => route('member.profile.update'), 'method' => 'PUT', 'fields' => [['name','Nama','text',$user->name], ['nim','NIM/NIS','text',$user->member->nim], ['class_or_division','Kelas atau divisi','text',$user->member->class_or_division], ['whatsapp','Nomor WhatsApp','tel',$user->member->whatsapp], ['password','Password baru (opsional)','password'], ['password_confirmation','Ulangi password baru','password']]])
@endsection
