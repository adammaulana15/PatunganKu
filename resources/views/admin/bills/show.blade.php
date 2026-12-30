@extends('layouts.app')
@section('title', 'Detail Iuran')
@section('content')
<a href="{{ route('admin.bills.index') }}">&larr; Semua iuran</a>
<div class="card card-body my-3"><h2 class="h4">{{ $type->name }}</h2>
  <p class="mb-3">@rp($type->amount) per orang &middot; {{ $type->frequencyLabel() }}<br>
  @if ($type->isAutomatic())<span class="badge bg-{{ $type->is_active ? 'success' : 'secondary' }}">{{ $type->is_active ? 'Tagihan dibuat otomatis' : 'Otomatis dihentikan' }}</span><br>@endif{{ $type->description }}</p>
  <form class="d-flex flex-wrap gap-2 align-items-end" method="post" action="{{ route('admin.dues.generate', $type) }}">@csrf
    <label>Jatuh tempo<input class="form-control" type="date" name="due_date" value="{{ ($type->isAutomatic() ? today() : now()->endOfMonth())->format('Y-m-d') }}" required></label>
    <button class="btn btn-primary">{{ $type->frequency === 'once' ? 'Tagih anggota baru' : 'Tagih periode ini' }}</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.dues.edit', $type) }}">Ubah iuran</a>
  </form>
  <form class="mt-2" method="post" action="{{ route('admin.dues.destroy', $type) }}" data-confirm="Hapus iuran beserta seluruh tagihannya?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus iuran</button></form>
</div>
<div class="d-flex flex-wrap gap-2 mb-3">
@foreach (['' => 'Semua', 'paid' => 'Sudah bayar', 'pending' => 'Menunggu', 'unpaid' => 'Belum bayar'] as $key => $label)
<a class="btn btn-sm {{ (string) request('status') === $key ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('admin.dues.show', [$type, 'status' => $key]) }}">{{ $label }}</a>
@endforeach
</div>
@include('partials.bills', ['rows' => $bills, 'mode' => 'admin']) {{ $bills->links() }}
@endsection
