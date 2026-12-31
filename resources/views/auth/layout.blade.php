@extends('layouts.base')
@section('body')
<div class="au">
  <aside class="au-side">
    <a href="{{ route('home') }}"><img src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="44"></a>
    <div>
      <h2>Iuran rapi,<br>semua anggota tahu.</h2>
      <p>Untuk organisasi, komunitas, dan kelompok apa pun.</p>
      @foreach (['receipt' => 'Buat banyak jenis iuran', 'shield-check' => 'Periksa bukti transfer dengan mudah', 'wallet' => 'Kas terbuka bagi seluruh anggota'] as $icon => $text)
      <div class="au-point"><span><i data-lucide="{{ $icon }}"></i></span>{{ $text }}</div>
      @endforeach
    </div>
    <small>&copy; {{ date('Y') }} {{ config('app.name') }}</small>
  </aside>
  <main class="au-main">
    <div class="au-box">
      <a class="btn btn-sm btn-outline-secondary mb-3" href="{{ route('home') }}"><i data-lucide="arrow-left"></i> Kembali ke beranda</a>
      <a class="d-lg-none d-block mb-4" href="{{ route('home') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Patunganku" height="40"></a>
      @yield('form')
    </div>
  </main>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.au-eye').forEach(b => b.onclick = () => {
    const input = b.previousElementSibling, show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    b.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
    b.querySelectorAll('svg').forEach(s => s.classList.toggle('d-none'));
});
</script>
@endpush
