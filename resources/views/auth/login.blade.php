@extends('layouts.base')
@section('title', 'Login')
@section('body')
<div class="container py-5" style="max-width:440px"><div class="card card-body">
<h1 class="h4">Login</h1>
@include('partials.errors')
<form method="post" action="{{ route('login') }}">
@csrf
@include('partials.fields', ['fields' => [['email','Email','email'], ['password','Password','password']]])
<label class="mb-3"><input type="checkbox" name="remember"> Ingat saya</label>
<button class="btn btn-primary w-100">Login</button>
</form>
<a class="mt-3 text-center" href="{{ route('register') }}">Belum punya akun? Daftar</a>
</div></div>
@endsection
