@extends('layouts.base')
@section('body')
@php($menu = ['super.dashboard' => ['Ringkasan', 'layout-dashboard'], 'super.users' => ['Pengguna', 'users'], 'super.groups' => ['Kelompok', 'building-2']])
<div class="d-lg-flex">
  <aside class="offcanvas-lg offcanvas-start side" id="side">
    <div class="p-3 w-100">
      <img class="logo-full" src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="34"><img class="logo-mini" src="{{ asset('assets/icon.svg') }}" alt="Patunganku" width="46" height="46">
      <div class="badge bg-warning text-dark d-block my-3 py-2">SUPER ADMIN</div>
      <nav class="nav flex-column gap-1">
        @foreach ($menu as $route => [$label, $icon])
        <a class="nav-link py-2 {{ request()->routeIs($route) || ($route === 'super.groups' && request()->routeIs('super.group')) ? 'active' : '' }}" href="{{ route($route) }}"><i data-lucide="{{ $icon }}"></i> {{ $label }}</a>
        @endforeach
        <form method="post" action="{{ route('super.logout') }}">@csrf<button class="btn w-100 text-start py-2"><i data-lucide="log-out"></i> Keluar</button></form>
      </nav>
    </div>
  </aside>
  <div class="flex-grow-1" style="min-width:0">
    <header class="d-flex align-items-center gap-3 bg-white border-bottom p-3">
      <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Menu"><i data-lucide="menu"></i></button>
      <h1 class="h4 mb-0">@yield('title')</h1>
    </header>
    <main class="p-3 p-lg-4">@include('partials.errors') @yield('content')</main>
  </div>
</div>
@endsection
