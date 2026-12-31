@extends('super.layout')
@section('title', 'Ringkasan')
@section('content')
<div class="row g-3 mb-3">
@foreach ($stats as [$label, $value, $icon, $tone, $query])
  <div class="col-6 col-xl-3">
    @if ($query === null)<div class="card card-body tile">@else<a class="card card-body tile" href="{{ route('super.users', $query) }}">@endif
      <span class="ico ico-{{ $tone }}"><i data-lucide="{{ $icon }}"></i></span><small class="text-secondary">{{ $label }}</small><span class="num">{{ $value }}</span>
    @if ($query === null)</div>@else</a>@endif
  </div>
@endforeach
</div>
<div class="row g-3 mb-3">
  <div class="col-lg-8"><div class="card card-body h-100"><h2 class="h6">Pengunjung dan halaman dibuka (14 hari)</h2><div style="height:240px"><canvas id="visits"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card card-body h-100"><h2 class="h6">Pengelola dan anggota</h2><div style="height:240px"><canvas id="roles"></canvas></div></div></div>
  <div class="col-12"><div class="card card-body"><h2 class="h6">Akun baru (14 hari)</h2><div style="height:180px"><canvas id="signups"></canvas></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card card-body h-100"><h2 class="h6">Terakhir aktif</h2>
    @forelse ($recent as $u)<div class="d-flex justify-content-between gap-2 border-top py-2"><span>{{ $u->name }}</span><span class="text-end">@include('super.status')</span></div>
    @empty <p class="text-secondary">Belum ada aktivitas.</p> @endforelse</div></div>
  <div class="col-lg-6"><div class="card card-body h-100"><h2 class="h6">Segera berakhir (30 hari)</h2>
    @forelse ($expiring as $g)<a class="d-flex justify-content-between border-top py-2 text-decoration-none" href="{{ route('super.group', $g->id) }}"><span>{{ $g->name }}</span><span class="badge bg-warning text-dark">{{ max(0, (int) now()->diffInDays($g->expires_at)) }} hari</span></a>
    @empty <p class="text-secondary">Tidak ada kelompok yang segera berakhir.</p> @endforelse</div></div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/chart.umd.js') }}"></script>
<script>
const c = {{ Js::from($chart) }};
const axis = {maintainAspectRatio: false, scales: {x: {grid: {display: false}}, y: {beginAtZero: true, ticks: {precision: 0}}}};
new Chart(document.getElementById('visits'), {type: 'line', data: {labels: c.labels, datasets: [
  {label: 'Pengunjung', data: c.visitors, borderColor: '#0E8F66', backgroundColor: '#0E8F6622', fill: true, tension: .35},
  {label: 'Halaman dibuka', data: c.views, borderColor: '#F4B740', backgroundColor: '#F4B740', tension: .35}]}, options: axis});
new Chart(document.getElementById('signups'), {type: 'bar', data: {labels: c.labels, datasets: [{label: 'Akun baru', data: c.signups, backgroundColor: '#0E8F66', borderRadius: 6, maxBarThickness: 30}]}, options: axis});
new Chart(document.getElementById('roles'), {type: 'doughnut', data: {labels: ['Pengelola', 'Anggota'], datasets: [{data: c.roles, backgroundColor: ['#F4B740', '#0E8F66'], borderWidth: 0}]}, options: {maintainAspectRatio: false, cutout: '68%'}});
</script>
@endpush
