@extends('layouts.base')
@section('body')
@php($menu = ['super.dashboard' => ['Ringkasan', 'layout-dashboard'], 'super.users' => ['Pengguna', 'users'], 'super.groups' => ['Kelompok', 'building-2'], 'super.feedback' => ['Kritik & Saran'.(($unread = \Illuminate\Support\Facades\DB::table('feedback')->whereNull('read_at')->count()) ? " ($unread)" : ''), 'message-square']])
<div class="d-lg-flex">
  <aside class="offcanvas-lg offcanvas-start side" id="side">
    <div class="side-inner">
      <div class="side-brand">
        <img class="logo-full" src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="34"><img class="logo-mini" src="{{ asset('assets/icon.svg') }}" alt="Patunganku" width="42" height="42">
      </div>
      <div class="badge bg-warning text-dark mb-3 py-2">SUPER ADMIN</div>
      <nav class="nav flex-column gap-1 flex-grow-1 flex-nowrap">
        @foreach ($menu as $route => [$label, $icon])
        <a class="nav-link {{ request()->routeIs($route) || ($route === 'super.groups' && request()->routeIs('super.group')) ? 'active' : '' }}" href="{{ route($route) }}" title="{{ $label }}"><i data-lucide="{{ $icon }}"></i><span>{{ $label }}</span></a>
        @endforeach
        <form class="mt-auto" method="post" action="{{ route('super.logout') }}">@csrf<button class="btn nav-link w-100 text-start" title="Keluar"><i data-lucide="log-out"></i><span>Keluar</span></button></form>
      </nav>
    </div>
  </aside>
  <div class="flex-grow-1" style="min-width:0">
    <header class="d-flex align-items-center gap-3 bg-white border-bottom p-3">
      @include('partials.side-toggle')
      <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Menu"><i data-lucide="menu"></i></button>
      <h1 class="h4 mb-0">@yield('title')</h1>
    </header>
    <main class="p-3 p-lg-4">@include('partials.errors') @yield('content')</main>
  </div>
</div>
@endsection
