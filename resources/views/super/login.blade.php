@extends('layouts.base')
@section('title', 'Super Admin')
@section('body')
<div class="container py-5" style="max-width:400px"><div class="card card-body">
<h1 class="h4">Super Admin</h1>
@include('partials.errors')
<form method="post">@csrf
<label class="w-100 mb-3">ID<input class="form-control" name="id" required></label>
<label class="w-100 mb-3">Password<input class="form-control" type="password" name="password" id="pw" required></label>
<label class="mb-3"><input type="checkbox" onclick="document.getElementById('pw').type = this.checked ? 'text' : 'password'"> Lihat password</label>
<button class="btn btn-primary w-100">Masuk</button>
</form></div></div>
@endsection
