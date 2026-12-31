@extends('super.layout')
@section('title', 'Kelompok')
@section('content')
<div class="row g-3 mb-3">
@forelse ($groups as $g)
@php($s = $stats->get($g->id))
@php($left = max(0, (int) now()->diffInDays($g->expires_at)))
<div class="col-md-6 col-xl-4"><a class="card card-body tile" href="{{ route('super.group', $g->id) }}">
  <span class="ico ico-g"><i data-lucide="building-2"></i></span>
  <span class="num">{{ $g->name }}</span>
  <small class="text-secondary">Kode {{ $g->join_code }} &middot; {{ $s?->total ?? 0 }} akun</small>
  <small class="text-secondary">Aktif terakhir: {{ $s?->seen ? \Illuminate\Support\Carbon::parse($s->seen)->locale('id')->diffForHumans() : 'belum tercatat' }}</small>
  <span class="badge {{ $left <= 30 ? 'bg-warning text-dark' : 'bg-success' }} align-self-start mt-2">Sisa {{ $left }} hari</span>
</a></div>
@empty <p class="text-secondary">Belum ada kelompok.</p>
@endforelse
</div>
{{ $groups->links() }}
@endsection
