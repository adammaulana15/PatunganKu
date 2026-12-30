@extends('layouts.app')
@section('title', 'Pengaturan Organisasi')
@section('content')
<div class="alert alert-info" style="max-width:640px">Kode gabung anggota: <b class="fs-4 user-select-all">{{ $setting?->join_code }}</b><br>Bagikan hanya kepada anggota kelompok Anda.</div>
@include('partials.form', ['action' => route('admin.settings.update'), 'method' => 'PUT', 'fields' => [['name','Nama organisasi','text',$setting?->name], ['bank_name','Nama bank','text',$setting?->bank_name], ['account_number','Nomor rekening','text',$setting?->account_number], ['account_holder','Atas nama','text',$setting?->account_holder], ['default_amount','Iuran default','number',$setting?->default_amount]]])
<div class="card card-body mt-3" style="max-width:640px">
  <h2 class="h5">Warna dashboard</h2>
  <p class="text-secondary">Berlaku untuk bendahara dan seluruh anggota kelompok Anda.</p>
  <form method="post" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')
    @foreach (['name', 'bank_name', 'account_number', 'account_holder', 'default_amount'] as $field)
    <input type="hidden" name="{{ $field }}" value="{{ $setting?->$field }}">
    @endforeach
    <div class="d-flex flex-wrap gap-2 mb-3">
      @foreach (['#0B3B32' => 'Hijau bawaan', '#172554' => 'Biru navy', '#1D4ED8' => 'Biru', '#7F1D1D' => 'Marun', '#B91C1C' => 'Merah', '#6D28D9' => 'Ungu', '#C2410C' => 'Oranye', '#1F2937' => 'Abu gelap'] as $hex => $label)
      <button type="button" class="btn border rounded-circle p-0 swatch" data-color="{{ $hex }}" title="{{ $label }}" aria-label="{{ $label }}" style="width:40px;height:40px;background:{{ $hex }}"></button>
      @endforeach
    </div>
    <label class="form-label" for="theme_color">Atau pilih warna sendiri</label>
    <input type="color" class="form-control form-control-color mb-3" name="theme_color" id="theme_color" value="{{ $setting?->theme_color ?? '#0B3B32' }}">
    <button class="btn btn-primary">Simpan warna</button>
    <small class="d-block text-secondary mt-2">Warna terang otomatis digelapkan agar tulisan tetap terbaca.</small>
  </form>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.swatch').forEach(b => b.onclick = () => document.getElementById('theme_color').value = b.dataset.color);
</script>
@endpush
