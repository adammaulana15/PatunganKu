@extends('super.layout')
@section('title', 'Detail Kelompok')
@section('content')
<h1 class="h4">{{ $group->name }}</h1>
<p>Kode {{ $group->join_code }} &middot; Saldo @rp($balance) &middot; Berakhir {{ $group->expires_at->format('d-m-Y') }}</p>
<div class="d-flex flex-wrap gap-2 mb-3">
<a class="btn btn-outline-secondary" href="{{ route('super.chat.index', $group->id) }}"><i data-lucide="message-circle"></i> Chat grup</a>
<form method="post" action="{{ route('super.group.extend', $group->id) }}">@csrf<button class="btn btn-primary">Perpanjang 6 bulan</button></form>
<form class="d-flex gap-2" method="post" action="{{ route('super.group.destroy', $group->id) }}" data-confirm="Hapus kelompok dan SELURUH datanya?">@csrf @method('DELETE')<input class="form-control" name="confirm" placeholder="Ketik kode untuk hapus" required><button class="btn btn-danger text-nowrap">Hapus kelompok</button></form>
</div>
<h2 class="h5">Akun</h2>
<div class="card table-responsive mb-3"><table class="table mb-0">@foreach ($users as $u)<tr><td>{{ $u->name }}<br><small>{{ $u->email }}</small></td><td>{{ $u->role === 'admin' ? 'Pengelola' : 'Anggota' }}</td><td>@include('super.status')</td></tr>@endforeach</table></div>
<h2 class="h5">Iuran</h2>
<div class="card table-responsive mb-3"><table class="table mb-0">@forelse ($types as $d)<tr><td>{{ $d->name }}</td><td>{{ $d->frequencyLabel() }}</td><td>{{ $d->paid_count }} / {{ $d->bills_count }} lunas</td><td>@rp($d->collected)</td></tr>@empty <tr><td>Belum ada iuran.</td></tr>@endforelse</table></div>
<h2 class="h5">20 transaksi terakhir</h2>
@include('partials.tx', ['rows' => $transactions])
@endsection
