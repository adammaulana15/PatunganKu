@extends('layouts.base')
@section('body')
@php
$user = auth()->user();
$menu = $user->isAdmin()
    ? [['admin.dashboard','Dashboard','layout-dashboard'],['admin.members.index','Data Anggota','users'],['admin.bills.index','Tagihan Iuran','receipt'],['admin.payments.index','Pembayaran','credit-card'],['admin.transactions.index','Transaksi Kas','wallet'],['admin.reports.index','Laporan Keuangan','file-text'],['chat.index','Chat','message-circle'],['admin.settings.edit','Pengaturan','settings']]
    : [['member.dashboard','Dashboard','layout-dashboard'],['member.profile','Profil Saya','user'],['member.bills','Tagihan Saya','receipt'],['member.history','Riwayat','history'],['member.transparency','Transparansi Kas','wallet'],['chat.index','Chat','message-circle']];
$notif = $user->isAdmin() ? \App\Models\DuesBill::where('status','pending')->count() : $user->member->bills()->where('status','unpaid')->count();
$theme = \App\Models\OrganizationSetting::first()?->themeShades();
@endphp
@if ($theme)
<style>
aside.side{--pine:{{ $theme[0] }};--bs-offcanvas-bg:{{ $theme[0] }}}
:root{--pine:{{ $theme[0] }};--g:{{ $theme[1] }}}
.side a.active{background:#fff;color:{{ $theme[0] }}}
.book .num{color:#fff}
.btn-primary{--bs-btn-bg:{{ $theme[1] }};--bs-btn-border-color:{{ $theme[1] }};--bs-btn-hover-bg:{{ $theme[0] }};--bs-btn-hover-border-color:{{ $theme[0] }};--bs-btn-active-bg:{{ $theme[0] }}}
a.tile:hover{border-color:{{ $theme[1] }}}
</style>
@endif
<div class="d-lg-flex">
  <aside class="offcanvas-lg offcanvas-start side" id="side">
    <div class="side-inner">
      <div class="side-brand">
        <img class="logo-full" src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="34"><img class="logo-mini" src="{{ asset('assets/icon.svg') }}" alt="Patunganku" width="42" height="42">
        <button class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#side"></button>
      </div>
      <nav class="nav flex-column gap-1 flex-grow-1 flex-nowrap">
        @foreach ($menu as [$route, $label, $icon])
        <a class="nav-link {{ $route === 'admin.settings.edit' ? 'mt-auto' : '' }} {{ request()->routeIs(str_replace('.index', '.*', $route)) ? 'active' : '' }}" href="{{ route($route) }}" title="{{ $label }}"><i data-lucide="{{ $icon }}"></i><span>{{ $label }}</span></a>
        @endforeach
        <form class="{{ $user->isAdmin() ? '' : 'mt-auto' }}" method="post" action="{{ route('logout') }}">@csrf<button class="btn nav-link w-100 text-start" title="Logout"><i data-lucide="log-out"></i><span>Logout</span></button></form>
      </nav>
    </div>
  </aside>
  <div class="flex-grow-1 min-vw-0" style="min-width:0">
    <header class="bg-white border-bottom p-3 d-flex align-items-center gap-3">
      @include('partials.side-toggle')
      <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#side"><i data-lucide="menu"></i></button>
      <div class="me-auto"><h1 class="h5 mb-0">@yield('title')</h1><small class="text-secondary">{{ $user->isAdmin() ? 'Admin' : 'Anggota' }} / @yield('title')</small></div>
      <a class="text-secondary" title="Notifikasi" href="{{ route($user->isAdmin() ? 'admin.payments.index' : 'member.bills', $user->isAdmin() ? ['status' => 'pending'] : []) }}"><i data-lucide="bell"></i>@if ($notif)<span class="badge bg-danger">{{ $notif }}</span>@endif</a>
      @php($chatUnread = \App\Http\Controllers\ChatController::unreadTotal($user))
      <a class="text-secondary" href="{{ route('chat.index') }}" title="Chat"><i data-lucide="message-circle"></i>@if ($chatUnread)<span class="badge bg-danger">{{ $chatUnread }}</span>@endif</a>
      <a class="user-chip" href="{{ route($user->isAdmin() ? 'photo.edit' : 'member.profile') }}" title="Profil saya">
        <span class="user-name"><b>{{ $user->name }}</b><small>{{ $user->isAdmin() ? 'Bendahara' : 'Anggota' }}</small></span>
        @include('partials.avatar', ['size' => 48])
      </a>
    </header>
    <main class="p-3 p-lg-4">
      @php($org = \App\Models\OrganizationSetting::first())
      @if ($org?->expires_at)
      <div class="alert {{ $org->expires_at->lte(now()->addDays(30)) ? 'alert-warning' : 'alert-light border' }}">
        <b>{{ $org->name }}</b>. Seluruh akun dan data dihapus permanen pada <b>{{ $org->expires_at->format('d-m-Y') }}</b>.
        @if ($user->isAdmin())
        <br>Kode gabung: <b class="user-select-all">{{ $org->join_code }}</b>.
        <a href="{{ route('admin.reports.csv', ['period' => 'custom', 'from' => '2000-01-01', 'to' => date('Y-m-d')]) }}">Unduh cadangan transaksi (CSV)</a>
        @endif
      </div>
      @endif
      @include('partials.errors') @yield('content')</main>
  </div>
</div>
@endsection
