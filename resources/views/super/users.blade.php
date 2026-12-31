@extends('super.layout')
@section('title', 'Pengguna')
@section('content')
@php
$columns = ['name' => 'Nama', 'email' => 'Email', 'role' => 'Peran', 'group' => 'Kelompok', 'code' => 'Kode gabung', 'number' => 'No. anggota', 'nim' => 'No. identitas', 'division' => 'Divisi', 'wa' => 'WhatsApp', 'join' => 'Tgl bergabung', 'member_status' => 'Status anggota', 'created' => 'Waktu daftar', 'status' => 'Online', 'left' => 'Sisa masa aktif'];
$default = ['name', 'email', 'role', 'group', 'status', 'left'];
@endphp
@include('partials.stats', ['stats' => $stats])
<div class="row g-3 mb-3">
  <div class="col-lg-8"><div class="card card-body h-100"><h2 class="h6">Pendaftaran 14 hari terakhir</h2><div style="height:220px"><canvas id="signups"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card card-body h-100"><h2 class="h6">Pengelola dan anggota</h2><div style="height:220px"><canvas id="roles"></canvas></div></div></div>
</div>
<form class="d-flex flex-wrap gap-2 mb-3">
<input class="form-control w-auto" name="search" placeholder="Nama, email, WA, identitas" value="{{ request('search') }}">
<select class="form-select w-auto" name="role">@foreach (['' => 'Semua peran', 'admin' => 'Pengelola', 'member' => 'Anggota'] as $k => $v)<option value="{{ $k }}" @selected((string) request('role') === $k)>{{ $v }}</option>@endforeach</select>
<select class="form-select w-auto" name="offline">@foreach ([0 => 'Semua aktivitas', 7 => 'Tidak aktif 7 hari', 30 => 'Tidak aktif 30 hari', 90 => 'Tidak aktif 90 hari'] as $k => $v)<option value="{{ $k }}" @selected((int) request('offline') === $k)>{{ $v }}</option>@endforeach</select>
<button class="btn btn-primary">Tampilkan</button></form>
<details class="card card-body mb-3"><summary class="fw-semibold">Pilih kolom tabel</summary>
  <div class="d-flex flex-wrap gap-3 mt-3">@foreach ($columns as $key => $label)<label><input type="checkbox" class="form-check-input col-toggle" value="{{ $key }}" @checked(in_array($key, $default))> {{ $label }}</label>@endforeach</div>
  <div class="mt-3"><button type="button" class="btn btn-sm btn-outline-secondary" data-preset="all">Semua</button> <button type="button" class="btn btn-sm btn-outline-secondary" data-preset="default">Bawaan</button></div>
</details>
<div class="card table-responsive mb-3"><table class="table table-hover align-middle mb-0 text-nowrap">
<thead><tr>@foreach ($columns as $key => $label)<th data-col="{{ $key }}">{{ $label }}</th>@endforeach<th>Aksi</th></tr></thead><tbody>
@forelse ($users as $u)
@php
$g = $groups->get($u->organization_id);
$m = $u->member;
$row = ['name' => $u->name, 'email' => $u->email, 'role' => $u->role === 'admin' ? 'Pengelola' : 'Anggota', 'code' => $g?->join_code, 'number' => $m?->member_number, 'nim' => $m?->nim, 'division' => $m?->class_or_division, 'wa' => $m?->whatsapp, 'join' => $m?->join_date?->format('d-m-Y'), 'member_status' => $m ? ($m->status === 'active' ? 'Aktif' : 'Nonaktif') : null, 'created' => $u->created_at?->format('d-m-Y H:i')];
@endphp
<tr>@foreach ($columns as $key => $label)<td data-col="{{ $key }}">
  @if ($key === 'group') @if ($g)<a href="{{ route('super.group', $g->id) }}">{{ $g->name }}</a>@else - @endif
  @elseif ($key === 'status') @include('super.status')
  @elseif ($key === 'left') {{ $g?->expires_at ? max(0, (int) now()->diffInDays($g->expires_at)).' hari' : '-' }}
  @else {{ $row[$key] ?? '-' }}
  @endif
</td>@endforeach
<td>@if ($u->role !== 'admin')<form method="post" action="{{ route('super.users.destroy', $u->id) }}" data-confirm="Hapus permanen akun {{ $u->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@else<small>Lewat kelompok</small>@endif</td></tr>
@empty <tr><td colspan="{{ count($columns) + 1 }}">Tidak ada pengguna.</td></tr> @endforelse
</tbody></table></div>
{{ $users->links() }}
@endsection
@push('scripts')
<script src="{{ asset('assets/chart.umd.js') }}"></script>
<script>
const signups = {{ Js::from($signups) }};
new Chart(document.getElementById('signups'), {type: 'bar', data: {labels: signups.map(d => d.label), datasets: [{label: 'Akun baru', data: signups.map(d => d.total), backgroundColor: '#0E8F66', borderRadius: 6}]}, options: {maintainAspectRatio: false, scales: {y: {beginAtZero: true, ticks: {precision: 0}}}}});
new Chart(document.getElementById('roles'), {type: 'doughnut', data: {labels: ['Pengelola', 'Anggota'], datasets: [{data: [{{ $admins }}, {{ $members }}], backgroundColor: ['#F4B740', '#0E8F66']}]}, options: {maintainAspectRatio: false}});

const boxes = [...document.querySelectorAll('.col-toggle')], defaults = {{ Js::from($default) }};
let saved = null;
try { saved = JSON.parse(localStorage.getItem('super-columns')); } catch (e) {}
function apply(keys) {
    boxes.forEach(b => {
        if (keys) b.checked = keys.includes(b.value);
        document.querySelectorAll(`[data-col="${b.value}"]`).forEach(c => c.hidden = !b.checked);
    });
    try { localStorage.setItem('super-columns', JSON.stringify(boxes.filter(b => b.checked).map(b => b.value))); } catch (e) {}
}
boxes.forEach(b => b.onchange = () => apply());
document.querySelectorAll('[data-preset]').forEach(btn => btn.onclick = () => apply(btn.dataset.preset === 'all' ? boxes.map(b => b.value) : defaults));
apply(Array.isArray(saved) ? saved : null);
</script>
@endpush
