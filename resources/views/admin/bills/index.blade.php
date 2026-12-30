@extends('layouts.app')
@section('title', 'Tagihan Iuran')
@section('content')
<a class="btn btn-primary mb-3" href="{{ route('admin.bills.create') }}">+ Buat iuran baru</a>
<div class="row g-3">
@forelse ($types as $d)
@php($percent = $d->bills_count ? round($d->paid_count / $d->bills_count * 100) : 0)
<div class="col-md-6 col-xl-4"><a class="card card-body tile" href="{{ route('admin.dues.show', $d) }}">
  <span class="ico ico-g"><i data-lucide="receipt"></i></span>
  <small class="text-secondary">{{ $d->frequencyLabel() }}{{ $d->isAutomatic() && ! $d->is_active ? ' (dihentikan)' : '' }} &middot; @rp($d->amount) per orang</small>
  <span class="num">{{ $d->name }}</span>
  <div class="progress my-2" style="height:8px"><div class="progress-bar bg-success" style="width:{{ $percent }}%"></div></div>
  <div>{{ $d->paid_count }} dari {{ $d->bills_count }} tagihan lunas</div>
  <div class="text-secondary">Terkumpul @rp($d->collected)</div>
  @if ($d->pending_count)<span class="badge bg-warning text-dark mt-2">{{ $d->pending_count }} menunggu diperiksa</span>@endif
</a></div>
@empty <p class="text-secondary">Belum ada iuran. Buat iuran pertama, misalnya Iuran Kas atau Kaos.</p>
@endforelse
</div>
@endsection
