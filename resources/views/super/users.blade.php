@extends('super.layout')
@section('title', 'Pengguna')
@section('content')
<form class="d-flex flex-wrap gap-2 mb-3">
<input class="form-control w-auto" name="search" placeholder="Nama atau email" value="{{ request('search') }}">
<select class="form-select w-auto" name="offline">@foreach ([0 => 'Semua', 7 => 'Tidak aktif 7 hari', 30 => 'Tidak aktif 30 hari', 90 => 'Tidak aktif 90 hari'] as $k => $v)<option value="{{ $k }}" @selected((int) request('offline') === $k)>{{ $v }}</option>@endforeach</select>
<button class="btn btn-primary">Tampilkan</button></form>
<div class="card table-responsive mb-3"><table class="table align-middle mb-0"><tr><th>Pengguna</th><th>Kelompok</th><th>Status</th><th>Sisa masa aktif</th><th>Aksi</th></tr>
@forelse ($users as $u)
@php($g = $groups->get($u->organization_id))
<tr><td>{{ $u->name }} <span class="badge bg-light text-dark">{{ $u->role === 'admin' ? 'Pengelola' : 'Anggota' }}</span><br><small>{{ $u->email }}</small></td>
<td>@if ($g)<a href="{{ route('super.group', $g->id) }}">{{ $g->name }}</a>@endif</td>
<td>@include('super.status')</td>
<td>@if ($g?->expires_at){{ max(0, (int) now()->diffInDays($g->expires_at)) }} hari<br><small>{{ $g->expires_at->format('d-m-Y') }}</small>@endif</td>
<td>@if ($u->role !== 'admin')<form method="post" action="{{ route('super.users.destroy', $u->id) }}" data-confirm="Hapus permanen akun {{ $u->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@else<small>Lewat kelompok</small>@endif</td></tr>
@empty <tr><td colspan="5">Tidak ada pengguna.</td></tr> @endforelse</table></div>
{{ $users->links() }}
@endsection
