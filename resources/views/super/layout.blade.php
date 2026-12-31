@extends('layouts.base')
@section('body')
<nav class="navbar p-3" style="background:#0B3B32">
  <div class="container flex-wrap gap-2">
    <b class="text-white me-auto">Super Admin</b>
    @foreach (['super.dashboard' => 'Ringkasan', 'super.users' => 'Pengguna', 'super.groups' => 'Kelompok'] as $route => $label)
    <a class="btn btn-sm {{ request()->routeIs($route) ? 'btn-warning' : 'btn-outline-light' }}" href="{{ route($route) }}">{{ $label }}</a>
    @endforeach
    <form method="post" action="{{ route('super.logout') }}">@csrf<button class="btn btn-sm btn-danger">Keluar</button></form>
  </div>
</nav>
<main class="container py-4">@include('partials.errors') @yield('content')</main>
@endsection
