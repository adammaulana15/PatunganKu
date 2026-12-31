@extends('super.layout')
@section('title', 'Kritik & Saran')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
@foreach (['' => 'Semua', 'kritik' => 'Kritik', 'saran' => 'Saran', 'pertanyaan' => 'Pertanyaan'] as $key => $label)
<a class="btn btn-sm {{ (string) request('category') === $key ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('super.feedback', $key ? ['category' => $key] : []) }}">{{ $label }}</a>
@endforeach
</div>
@forelse ($items as $item)
<div class="card card-body mb-3">
  <div class="d-flex flex-wrap justify-content-between gap-2">
    <div><span class="badge bg-{{ $item->category === 'kritik' ? 'danger' : ($item->category === 'saran' ? 'success' : 'warning text-dark') }}">{{ ucfirst($item->category) }}</span>
      <b>{{ $item->name ?: 'Anonim' }}</b> <small>{{ $item->email }}</small> @unless ($item->read_at)<span class="badge bg-primary">Baru</span>@endunless</div>
    <small class="text-secondary">{{ \Illuminate\Support\Carbon::parse($item->created_at)->format('d-m-Y H:i') }}</small>
  </div>
  <p class="my-2" style="white-space:pre-line;overflow-wrap:anywhere">{{ $item->message }}</p>
  <div class="d-flex gap-2">
    @unless ($item->read_at)<form method="post" action="{{ route('super.feedback.read', $item->id) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Tandai dibaca</button></form>@endunless
    <form method="post" action="{{ route('super.feedback.destroy', $item->id) }}" data-confirm="Hapus pesan?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  </div>
</div>
@empty <p class="text-secondary">Belum ada pesan.</p>
@endforelse
{{ $items->links() }}
@endsection
