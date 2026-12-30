@extends('layouts.base')
@section('title', 'Beranda')
@section('body')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
<style>
.lp{--g:#0E8F66;--n:#0B3B32;--p:#F4F7F5;--r:#E5604D;background:var(--p);color:var(--n);font-family:'Plus Jakarta Sans',sans-serif;overflow-x:hidden}
.lp h1,.lp h2,.lp .num,.lp .brand{font-family:'Plus Jakarta Sans',sans-serif;font-weight:800}
.lp h1{font-size:clamp(2.4rem,5.5vw,4.3rem);line-height:1.02;letter-spacing:-.02em}
.lp .b{display:inline-block;border:2px solid var(--n);border-radius:6px;padding:.65rem 1.2rem;background:transparent;color:var(--n);font-weight:600;text-decoration:none}
.lp .b.on,.lp .b:hover{background:var(--n);color:#fff}
.lp .b:focus-visible,.lp .m:focus-visible{outline:3px solid #F59E0B;outline-offset:2px}
.book{background:#fff;border:2px solid var(--n);border-radius:6px 18px 18px 6px;box-shadow:12px 12px 0 var(--g);padding:1.25rem 1.25rem 1.25rem 2rem;background-image:linear-gradient(90deg,transparent 14px,#f4a9a9 14px 16px,transparent 16px)}
.num{font-size:2.6rem;font-variant-numeric:tabular-nums}
.m{display:flex;justify-content:space-between;align-items:center;width:100%;border:0;border-bottom:1px solid #DCE7E1;background:none;padding:.55rem 0;color:var(--n);text-align:left}
.stamp{border:3px double var(--r);color:var(--r);border-radius:4px;padding:0 .6rem;font-weight:800;transform:rotate(-9deg);animation:hit .3s ease-out}
.m[aria-pressed=true] .stamp{border-color:var(--g);color:var(--g)}
@keyframes hit{from{transform:scale(2.4) rotate(8deg);opacity:0}}
.band{background:var(--n);color:#fff}.band .b{border-color:#fff;color:#fff}.band .b.on{background:#fff;color:var(--n)}
.row-line{border-top:2px solid var(--n);padding:1.1rem 0}
.lp input[type=range]{width:100%;accent-color:var(--g)}
@media(prefers-reduced-motion:reduce){.stamp{animation:none}}
</style>
<div class="lp">
<nav class="container d-flex align-items-center gap-2 py-3">
  <a class="me-auto" href="{{ route('home') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Patunganku" height="40"></a>
  @auth <a class="b on" href="{{ route('dashboard') }}">Dashboard</a>
  @else <a class="b" href="{{ route('login') }}">Login</a> <a class="b on" href="{{ route('register') }}">Daftar</a> @endauth
</nav>

<header class="container py-5"><div class="row g-5 align-items-center">
  <div class="col-lg-6">
    <h1>Kelola Kas Organisasi Lebih Mudah dan Transparan.</h1>
    <p class="fs-5 my-4" style="max-width:34rem">Sistem pencatatan kas dan iuran anggota yang membantu organisasi mengelola keuangan secara digital, praktis, dan transparan.</p>
    <a class="b on" href="{{ route('register') }}">Daftar untuk kelompok Anda</a>
    <p class="mt-4 mb-0">Coba dulu: ketuk nama di buku kas untuk mencatat iurannya.</p>
  </div>
  <div class="col-lg-6"><div class="book">
    <div class="d-flex justify-content-between align-items-end flex-wrap">
      <div>Saldo kas (simulasi)<div class="num" id="saldo" aria-live="polite">Rp 0</div></div>
      <div id="count" class="fw-semibold">0 dari 5 lunas</div>
    </div>
    <div class="progress my-2" style="height:8px"><div class="progress-bar bg-success" id="bar" style="width:0"></div></div>
    <div id="list"></div>
    <button class="b mt-3" id="reset">Ulangi simulasi</button>
  </div></div>
</div></header>

<section class="band py-5"><div class="container">
  <h2 class="mb-4">Cara kerja sistem</h2>
  <div class="d-flex flex-wrap gap-2 mb-4" id="steps">
    <button class="b on" data-t="Bendahara membuat tagihan bulanan untuk seluruh anggota aktif. Tagihan ganda dicegah otomatis.">1. Buat tagihan</button>
    <button class="b" data-t="Anggota mentransfer iuran, lalu mengunggah bukti berformat JPG, PNG, atau PDF.">2. Unggah bukti</button>
    <button class="b" data-t="Bendahara memeriksa bukti. Jika disetujui, pemasukan tercatat dan saldo bertambah.">3. Verifikasi</button>
  </div>
  <p class="fs-4 mb-0" id="stepText" aria-live="polite" style="max-width:40rem;min-height:4rem">Bendahara membuat tagihan bulanan untuk seluruh anggota aktif. Tagihan ganda dicegah otomatis.</p>
</div></section>

<section class="container py-5"><div class="row g-5">
  <div class="col-lg-6">
    <h2>Hitung potensi kas organisasi</h2>
    <label class="d-block mt-4">Jumlah anggota: <b id="oa">30</b><input type="range" id="a" min="5" max="150" value="30"></label>
    <label class="d-block mt-3">Iuran per bulan: <b id="oi"></b><input type="range" id="i" min="5000" max="100000" step="5000" value="20000"></label>
    <div class="mt-3">Terkumpul dalam 12 bulan jika semua lunas<div class="num" id="total"></div></div>
  </div>
  <div class="col-lg-6">
    <h2>Fitur unggulan</h2>
    @foreach (['Tagihan iuran' => 'Dibuat sekaligus untuk semua anggota aktif.', 'Bukti transfer' => 'Hanya dapat dilihat pemilik dan bendahara.', 'Laporan' => 'Diunduh dalam bentuk PDF atau CSV.'] as $t => $d)
    <div class="row-line"><b class="d-block fs-5">{{ $t }}</b>{{ $d }}</div>
    @endforeach
  </div>
</div></section>

<section class="container pb-5">
  <h2>Manfaat</h2>
  <div class="row g-4 mt-1">
    <div class="col-md-6"><div class="row-line"><b class="fs-5 d-block">Untuk bendahara</b>Saldo dihitung otomatis dan tunggakan langsung terlihat, tanpa rekap manual.</div></div>
    <div class="col-md-6"><div class="row-line"><b class="fs-5 d-block">Untuk anggota</b>Status pembayaran dan penggunaan kas dapat dipantau kapan saja.</div></div>
  </div>
</section>
<footer class="band text-center py-3"><img src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="32"><div class="mt-2">&copy; {{ date('Y') }} {{ config('app.name') }}</div></footer>
</div>
@endsection
@push('scripts')
<script>
(() => {
  const $ = id => document.getElementById(id);
  const rp = n => 'Rp ' + n.toLocaleString('id-ID');
  const names = ['Alya', 'Bima', 'Citra', 'Dimas', 'Eka'], fee = 20000;
  const paid = new Set();
  function update() {
    $('saldo').textContent = rp(paid.size * fee);
    $('count').textContent = paid.size + ' dari ' + names.length + ' lunas';
    $('bar').style.width = paid.size / names.length * 100 + '%';
  }
  function draw() {
    $('list').replaceChildren(...names.map(name => {
      const b = document.createElement('button');
      const show = () => {
        const ok = paid.has(name);
        b.setAttribute('aria-pressed', ok);
        b.innerHTML = `<span>${name}<small class="d-block">Iuran ${rp(fee)}</small></span><span class="stamp">${ok ? 'LUNAS' : 'BELUM'}</span>`;
      };
      b.className = 'm';
      b.onclick = () => { paid.has(name) ? paid.delete(name) : paid.add(name); show(); update(); };
      show();
      return b;
    }));
    update();
  }
  $('reset').onclick = () => { paid.clear(); draw(); };
  const steps = document.querySelectorAll('#steps button');
  steps.forEach(s => s.onclick = () => {
    steps.forEach(x => x.classList.toggle('on', x === s));
    $('stepText').textContent = s.dataset.t;
  });
  function calc() {
    $('oa').textContent = $('a').value;
    $('oi').textContent = rp(+$('i').value);
    $('total').textContent = rp($('a').value * $('i').value * 12);
  }
  $('a').oninput = $('i').oninput = calc;
  draw(); calc();
})();
</script>
@endpush
