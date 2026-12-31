@extends('super.layout')
@section('title', 'Kelompok')
@section('content')
<div class="card table-responsive mb-3"><table class="table align-middle mb-0"><tr><th>Kelompok</th><th>Kode</th><th>Akun</th><th>Aktivitas terakhir</th><th>Sisa</th><th></th></tr>
@forelse ($groups as $g)
@php($s = $stats->get($g->id))
<tr><td>{{ $g->name }}</td><td>{{ $g->join_code }}</td><td>{{ $s?->total ?? 0 }}</td>
<td>{{ $s?->seen ? \Illuminate\Support\Carbon::parse($s->seen)->locale('id')->diffForHumans() : 'Belum tercatat' }}</td>
<td>{{ max(0, (int) now()->diffInDays($g->expires_at)) }} hari</td>
<td><a class="btn btn-sm btn-primary" href="{{ route('super.group', $g->id) }}">Lihat</a></td></tr>
@empty <tr><td colspan="6">Belum ada kelompok.</td></tr> @endforelse</table></div>
{{ $groups->links() }}
@endsection
