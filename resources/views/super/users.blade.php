@extends('super.layout')
@section('title', 'Pengguna')
@section('content')
@php
$columns = ['name' => 'Nama', 'email' => 'Email', 'role' => 'Peran', 'group' => 'Kelompok', 'code' => 'Kode gabung', 'number' => 'No. anggota', 'nim' => 'No. identitas', 'division' => 'Divisi', 'wa' => 'WhatsApp', 'join' => 'Tgl bergabung', 'member_status' => 'Status anggota', 'created' => 'Waktu daftar', 'status' => 'Online', 'left' => 'Sisa masa aktif'];
$default = ['name', 'email', 'role', 'group', 'status', 'left'];
@endphp
<form class="card card-body d-flex flex-row flex-wrap gap-2 mb-3">
<input class="form-control w-auto flex-grow-1" name="search" placeholder="Nama, email, WA, identitas" value="{{ request('search') }}">
<select class="form-select w-auto" name="role">@foreach (['' => 'Semua peran', 'admin' => 'Pengelola', 'member' => 'Anggota'] as $k => $v)<option value="{{ $k }}" @selected((string) request('role') === $k)>{{ $v }}</option>@endforeach</select>
<select class="form-select w-auto" name="offline">@foreach ([0 => 'Semua aktivitas', 7 => 'Tidak aktif 7 hari', 30 => 'Tidak aktif 30 hari', 90 => 'Tidak aktif 90 hari'] as $k => $v)<option value="{{ $k }}" @selected((int) request('offline') === $k)>{{ $v }}</option>@endforeach</select>
<button class="btn btn-primary">Tampilkan</button></form>
<details class="card card-body mb-3"><summary class="fw-semibold">Pilih kolom tabel</summary>
  <div class="d-flex flex-wrap gap-3 mt-3">@foreach ($columns as $key => $label)<label><input type="checkbox" class="form-check-input col-toggle" value="{{ $key }}" @checked(in_array($key, $default))> {{ $label }}</label>@endforeach</div>
  <div class="mt-3"><button type="button" class="btn btn-sm btn-outline-secondary" data-preset="all">Semua</button> <button type="button" class="btn btn-sm btn-outline-secondary" data-preset="default">Bawaan</button></div>
</details>
<p class="text-secondary mb-2">{{ $users->total() }} akun ditemukan.</p>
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
  @elseif ($key === 'name') <span class="ico ico-{{ $u->role === 'admin' ? 'y' : 'g' }} mb-0 me-2 fw-bold">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span><b>{{ $u->name }}</b>
  @else {{ $row[$key] ?? '-' }}
  @endif
</td>@endforeach
<td>@if ($u->role !== 'admin')<form method="post" action="{{ route('super.users.destroy', $u->id) }}" data-confirm="Hapus permanen akun {{ $u->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@else<small>Lewat kelompok</small>@endif</td></tr>
@empty <tr><td colspan="{{ count($columns) + 1 }}">Tidak ada pengguna.</td></tr> @endforelse
</tbody></table></div>
{{ $users->links() }}
@endsection
@push('scripts')
<script>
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
