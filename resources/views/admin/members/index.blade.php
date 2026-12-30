@extends('layouts.app')
@section('title', 'Data Anggota')
@section('content')
<form class="d-flex flex-wrap gap-2 mb-3">
<input class="form-control w-auto" name="search" value="{{ request('search') }}" placeholder="Nama, NIM, nomor">
<select class="form-select w-auto" name="status"><option value="">Semua status</option><option value="active" @selected(request('status')==='active')>Aktif</option><option value="inactive" @selected(request('status')==='inactive')>Nonaktif</option></select>
<button class="btn btn-outline-secondary">Cari</button><a class="btn btn-primary ms-auto" href="{{ route('admin.members.create') }}">Tambah anggota</a></form>
<div class="card table-responsive mb-3"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Nomor</th><th>Nama / Email</th><th>NIM</th><th>Kelas</th><th>WhatsApp</th><th>Bergabung</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse ($members as $m)
<tr><td>{{ $m->member_number }}</td><td>{{ $m->user->name }}<br><small>{{ $m->user->email }}</small></td><td>{{ $m->nim }}</td><td>{{ $m->class_or_division }}</td><td>{{ $m->whatsapp }}</td><td>{{ $m->join_date->format('d-m-Y') }}</td>
<td><span class="badge bg-{{ $m->status === 'active' ? 'success' : 'secondary' }}">{{ $m->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.members.edit', $m) }}">Edit</a>
<form class="d-inline" method="post" action="{{ route('admin.members.destroy', $m) }}" data-confirm="Hapus anggota?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada anggota.</td></tr>
@endforelse
</tbody></table></div>{{ $members->links() }}
@endsection
