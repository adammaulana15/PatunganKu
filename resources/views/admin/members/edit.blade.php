@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
@include('partials.member-fields', ['action' => route('admin.members.update', $member), 'method' => 'PUT'])
@endsection
