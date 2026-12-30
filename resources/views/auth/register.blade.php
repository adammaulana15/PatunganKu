@extends('auth.layout')
@section('title', 'Daftar')
@section('form')
<h1 class="h3">Buat akun</h1>
<p class="text-secondary">Pilih sesuai peran Anda.</p>
@include('partials.errors')
<form method="post" action="{{ route('register') }}">
  @csrf
  <div class="au-role mb-3">
    @foreach (['join' => ['users', 'Gabung', 'Saya punya kode'], 'create' => ['plus-circle', 'Buat kelompok', 'Saya pengelola']] as $value => [$icon, $title, $sub])
    <input type="radio" class="btn-check" name="type" id="type-{{ $value }}" value="{{ $value }}" @checked(old('type', 'join') === $value)>
    <label for="type-{{ $value }}"><i data-lucide="{{ $icon }}"></i><b>{{ $title }}</b><small>{{ $sub }}</small></label>
    @endforeach
  </div>
  <div data-for="create">
    @include('auth.field', ['name' => 'organization_name', 'label' => 'Nama organisasi, komunitas, atau kelompok', 'hint' => 'Contoh: Komunitas Sepeda Pontianak'])
  </div>
  <div data-for="join">
    @include('auth.field', ['name' => 'join_code', 'label' => 'Kode gabung', 'hint' => '8 karakter dari pengelola'])
    @include('auth.field', ['name' => 'class_or_division', 'label' => 'Divisi atau bagian', 'hint' => 'Isi - jika tidak ada'])
    @include('auth.field', ['name' => 'whatsapp', 'label' => 'Nomor WhatsApp', 'type' => 'tel', 'hint' => '08xxxxxxxxxx'])
    @include('auth.field', ['name' => 'nim', 'label' => 'Nomor identitas (opsional)'])
  </div>
  @include('auth.field', ['name' => 'name', 'label' => 'Nama lengkap'])
  @include('auth.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
  @include('auth.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'hint' => 'Minimal 8 karakter'])
  @include('auth.field', ['name' => 'password_confirmation', 'label' => 'Ulangi password', 'type' => 'password'])
  <button class="btn btn-primary btn-lg w-100">Daftar</button>
</form>
<p class="text-center mt-4">Sudah punya akun? <a class="fw-semibold" href="{{ route('login') }}">Masuk</a></p>
@endsection
@push('scripts')
<script>
const show = () => {
    const type = document.querySelector('[name=type]:checked').value;
    document.querySelectorAll('[data-for]').forEach(el => el.hidden = el.dataset.for !== type);
};
document.querySelectorAll('[name=type]').forEach(r => r.onchange = show);
show();
</script>
@endpush
