@extends('auth.layout')
@section('title', 'Masuk')
@section('form')
<h1 class="h3">Selamat datang kembali</h1>
<p class="text-secondary">Masuk untuk melihat iuran dan kas kelompok Anda.</p>
@include('partials.errors')
<form method="post" action="{{ route('login') }}">
  @csrf
  @include('auth.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'hint' => 'nama@email.com'])
  @include('auth.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'hint' => 'Masukkan password'])
  <label class="d-block mb-3"><input class="form-check-input me-1" type="checkbox" name="remember"> Ingat saya</label>
  <button class="btn btn-primary btn-lg w-100">Masuk</button>
</form>
<p class="text-center mt-4">Belum punya akun? <a class="fw-semibold" href="{{ route('register') }}">Daftar</a></p>
@endsection
