@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('content')
@include('partials.member-fields', ['action' => route('admin.members.store')])
@endsection
