@extends('layouts.base')
@section('title', 'Beranda')
@section('body')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
<style>
html{scroll-behavior:smooth}
.lp{font-family:'Plus Jakarta Sans',sans-serif;overflow-x:clip}
.lp h1,.lp h2{font-weight:800;letter-spacing:-.02em}
.lp section{scroll-margin-top:80px;padding-top:2.25rem!important;padding-bottom:2.25rem!important}
.lp .container{max-width:1480px;padding-left:clamp(1rem,4vw,3rem);padding-right:clamp(1rem,4vw,3rem)}
.lp-strip{margin-top:-3rem;position:relative;z-index:2}
.lp-strip .lp-card{display:flex;align-items:center;gap:1rem;padding:1.1rem 1.3rem}
.lp-strip .ico,.lp-list .ico{margin:0;flex:0 0 auto}
.lp-list{display:flex;gap:.9rem;align-items:center;margin-top:1rem}
.lp-step-card{width:100%;height:100%;text-align:left;border:2px solid transparent;cursor:pointer;color:inherit}
.lp-step-card.on{border-color:#0E8F66;background:linear-gradient(150deg,#fff,#DDF4EA)}
.lp-big{font-size:2.4rem;font-weight:800;color:#DCE7E1;margin-left:auto}
.lp-nav{position:sticky;top:0;z-index:30;background:#ffffffcc;backdrop-filter:blur(14px)}
.lp-hero{color:#fff;padding:4rem 0 6rem;background:radial-gradient(circle at var(--x,100%) var(--y,100%),#F4B74055,transparent 35%),radial-gradient(circle at 90% 0,#17A97899,transparent 55%),#0B3B32;border-radius:0 0 42px 42px}
.lp-hero h1{font-size:clamp(1.85rem,3.2vw,2.9rem);line-height:1.22;letter-spacing:-.015em;max-width:22ch;text-wrap:balance}
.lp-pill{display:inline-block;border:1px solid #ffffff40;background:#ffffff14;border-radius:999px;padding:.35rem .9rem;font-size:.82rem;font-weight:600}
.lp-lead{max-width:34rem;font-size:1rem;line-height:1.75;color:#ffffffcc}
.lp-glass{background:#fff;color:#13261F;border-radius:28px;padding:1.5rem;box-shadow:0 30px 60px -20px #00000066;animation:float 6s ease-in-out infinite}
.lp-glass:hover,.lp-glass:focus-within{animation-play-state:paused}
.lp-row{display:flex;justify-content:space-between;align-items:center;width:100%;border:0;background:#F4F7F5;border-radius:14px;padding:.7rem 1rem;margin-top:.5rem;color:inherit;transition:.2s}
.lp-row[aria-pressed=true]{background:#DDF4EA}
.lp-card{height:100%;background:#fff;border-radius:24px;padding:1.6rem;box-shadow:0 12px 34px -18px #0b3b3355;transition:transform .25s}
.lp-card:hover{transform:translateY(-6px)}
.lp-step{border:0;border-radius:999px;padding:.7rem 1.3rem;font-weight:700;background:#fff}
.lp-step.on{background:#0B3B32;color:#fff}
.reveal.wait{opacity:0;transform:translateY(28px)}.reveal{transition:opacity .6s,transform .6s}
@keyframes float{50%{transform:translateY(-10px)}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.lp-glass{animation:none}.reveal{transition:none}}
.lp-actions{display:flex;flex-wrap:wrap;gap:.9rem}
@media(max-width:575.98px){
  .lp-hero{padding:2.75rem 0 3.5rem;border-radius:0 0 28px 28px}
  .lp-hero .container{padding-left:1.25rem;padding-right:1.25rem}
  .lp-hero h1{font-size:1.75rem;max-width:none}
  .lp-actions{flex-direction:column}.lp-actions .btn{width:100%;padding-top:.75rem!important;padding-bottom:.75rem!important}
  .lp-glass{padding:1.1rem;border-radius:20px;animation:none}
  .lp-nav .btn{padding:.35rem .8rem;font-size:.85rem}.lp-nav img{height:30px}
}
/* Latar dengan warna identitas: pinus, zamrud, emas, koral */
.lp{position:relative;background-color:#EAF8F1;background-image:
  radial-gradient(circle,#0E8F6624 1.3px,transparent 1.5px),
  radial-gradient(ellipse 45rem 32rem at 0% 28%,#2BC48A40,transparent 70%),
  radial-gradient(ellipse 40rem 30rem at 100% 45%,#F4B74038,transparent 70%),
  radial-gradient(ellipse 42rem 30rem at 8% 68%,#E5604D26,transparent 70%),
  radial-gradient(ellipse 50rem 36rem at 100% 85%,#0E8F6633,transparent 70%),
  linear-gradient(180deg,#F3FCF8,#E4F5EC 55%,#F2FBF6);
  background-size:24px 24px,auto,auto,auto,auto,auto}
.lp .lp-card{position:relative;overflow:hidden;background:#ffffffd9;backdrop-filter:blur(10px);border:1px solid #fff;box-shadow:0 18px 40px -22px #0B3B3266}
.lp .lp-card::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,#0E8F66,#2BC48A 45%,#F4B740 75%,#E5604D)}
.lp .lp-step-card.on{background:linear-gradient(150deg,#fff,#CFF1E1);border-color:#0E8F66}
.lp section>h2{color:#0B3B32}
.lp section>h2::after{content:"";display:block;width:64px;height:5px;margin:.7rem auto 0;border-radius:9px;background:linear-gradient(90deg,#0E8F66,#F4B740,#E5604D)}
.lp .lp-nav{background:#ffffffd9}
</style>
<div class="lp">
<nav class="lp-nav"><div class="container d-flex align-items-center gap-3 py-2">
  <a class="me-auto" href="{{ route('home') }}"><img src="{{ asset('assets/logo.svg') }}" alt="Patunganku" height="36"></a>
  @foreach (['fitur' => 'Fitur', 'cara' => 'Cara kerja', 'masukan' => 'Kritik & saran'] as $id => $label)<a class="d-none d-md-inline text-decoration-none text-reset fw-semibold" href="#{{ $id }}">{{ $label }}</a>@endforeach
  @auth <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
  @else <a class="btn btn-outline-secondary" href="{{ route('login') }}">Login</a><a class="btn btn-primary" href="{{ route('register') }}">Daftar</a> @endauth
</div></nav>

<header class="lp-hero" id="hero"><div class="container"><div class="row g-5 align-items-center">
  <div class="col-lg-7">
    <h1>Kelola Kas Organisasi Lebih Mudah dan Transparan.</h1>
    <p class="lp-lead mt-3 mb-4">Sistem pencatatan kas dan iuran anggota yang membantu organisasi mengelola keuangan secara digital, praktis, dan transparan.</p>
    <div class="lp-actions">
      <a class="btn btn-warning fw-bold px-4 py-2" href="{{ route('register') }}">Buat kelompok gratis</a>
      <a class="btn btn-outline-light px-4 py-2" href="#cara">Lihat cara kerja</a>
    </div>
  </div>
  <div class="col-lg-5"><div class="lp-glass ms-lg-auto" style="max-width:560px">
    <small>Coba ketuk anggota (simulasi)</small>
    <div class="fs-1 fw-bold" id="saldo" aria-live="polite">Rp 0</div>
    <div class="progress" style="height:10px"><div class="progress-bar bg-success" id="bar" style="width:0"></div></div>
    <div id="list"></div>
  </div></div>
</div></div></header>

<section class="container py-5" id="fitur"><h2 class="text-center mb-4">Fitur unggulan</h2><div class="row g-4">
@foreach ([['calendar-clock', 'Iuran fleksibel', 'Harian, mingguan, bulanan, atau sekali bayar.'], ['upload-cloud', 'Bukti transfer', 'Diunggah anggota dan hanya dilihat pemilik serta pengelola.'], ['line-chart', 'Laporan jelas', 'Grafik kas serta unduhan PDF dan CSV.'], ['key-round', 'Kode gabung', 'Data setiap kelompok terpisah.'], ['palette', 'Warna sendiri', 'Dashboard mengikuti warna kelompok Anda.'], ['eye', 'Kas transparan', 'Anggota dapat memantau pemasukan dan pengeluaran.']] as [$icon, $title, $text])
<div class="col-sm-6 col-lg-4 reveal"><div class="lp-card"><span class="ico ico-g"><i data-lucide="{{ $icon }}"></i></span><h3 class="h5 fw-bold">{{ $title }}</h3><p class="mb-0 text-secondary">{{ $text }}</p></div></div>
@endforeach
</div></section>

<section class="container py-5 reveal" id="cara"><h2 class="text-center mb-4">Cara kerja</h2>
<div class="row g-4" id="steps">
@foreach ([['user-plus', 'Buat kelompok', 'Daftar sebagai pengelola, dapatkan kode gabung, lalu bagikan kepada anggota.'], ['receipt', 'Buat iuran', 'Tentukan nama, nominal, dan jadwal. Anggota langsung melihat tagihannya.'], ['badge-check', 'Bayar dan verifikasi', 'Anggota mengunggah bukti. Setelah disetujui, saldo bertambah otomatis.']] as $n => [$icon, $title, $text])
<div class="col-md-4"><button type="button" class="lp-card lp-step-card {{ $n === 0 ? 'on' : '' }}"><span class="d-flex align-items-center"><span class="ico ico-g"><i data-lucide="{{ $icon }}"></i></span><span class="lp-big">0{{ $n + 1 }}</span></span><b class="d-block fs-5 mb-1">{{ $title }}</b><span class="text-secondary">{{ $text }}</span></button></div>
@endforeach
</div></section>

<section class="container py-5 reveal"><h2 class="text-center mb-4">Manfaat</h2><div class="row g-4">
@foreach (['Untuk pengelola' => [['calculator', 'Saldo dihitung otomatis tanpa rekap manual'], ['message-circle', 'Tunggakan dapat diingatkan lewat WhatsApp'], ['download', 'Laporan diunduh sebagai PDF atau CSV']], 'Untuk anggota' => [['smartphone', 'Tagihan mudah dilihat dari HP'], ['clock', 'Status dan riwayat pembayaran tercatat'], ['eye', 'Penggunaan kas dapat dipantau']]] as $heading => $items)
<div class="col-lg-6"><div class="lp-card"><h3 class="h4 fw-bold">{{ $heading }}</h3>@foreach ($items as [$icon, $text])<div class="lp-list"><span class="ico ico-{{ $loop->parent->first ? 'y' : 'g' }}"><i data-lucide="{{ $icon }}"></i></span>{{ $text }}</div>@endforeach</div></div>
@endforeach
</div>
<div class="row g-3 mt-1">
@foreach (['Berapa lama data disimpan?' => 'Akun dan data kelompok dihapus setelah 6 bulan. Unduh laporan sebelum tanggal tersebut.', 'Apakah pembayaran otomatis?' => 'Tidak. Anggota mentransfer sendiri, lalu pengelola memeriksa bukti.', 'Siapa yang melihat bukti transfer?' => 'Pemilik bukti, pengelola kelompok, dan pengelola sistem yang memegang database.'] as $q => $a)
<div class="col-lg-4"><details class="lp-card"><summary class="fw-bold">{{ $q }}</summary><p class="mb-0 mt-2 text-secondary">{{ $a }}</p></details></div>
@endforeach
</div></section>

<section class="container py-5 reveal" id="masukan"><div class="row g-4">
<div class="col-lg-5"><div class="book h-100"><h2 class="h2">Bantu kami menjadi lebih baik</h2><p>Setiap pesan dibaca oleh pengelola Patunganku.</p>
@foreach ([['lightbulb', 'Saran', 'Usulkan fitur yang Anda butuhkan'], ['triangle-alert', 'Kritik', 'Ceritakan bagian yang menyulitkan'], ['circle-help', 'Pertanyaan', 'Sertakan email agar dapat dibalas']] as [$icon, $title, $text])
<div class="lp-list"><span class="ico ico-y"><i data-lucide="{{ $icon }}"></i></span><div><b class="d-block">{{ $title }}</b><small>{{ $text }}</small></div></div>
@endforeach
</div></div>
<div class="col-lg-7"><div class="lp-card">
  <h2 class="h3">Kritik dan saran</h2><p class="text-secondary">Sampaikan pendapat Anda. Nama dan email boleh dikosongkan.</p>
  @include('partials.errors')
  <form method="post" action="{{ route('feedback.store') }}">@csrf
    <div class="d-flex flex-wrap gap-2 mb-3">@foreach (['saran' => 'Saran', 'kritik' => 'Kritik', 'pertanyaan' => 'Pertanyaan'] as $key => $label)<input type="radio" class="btn-check" name="category" id="cat-{{ $key }}" value="{{ $key }}" @checked(old('category', 'saran') === $key)><label class="btn btn-outline-success" for="cat-{{ $key }}">{{ $label }}</label>@endforeach</div>
    <div class="row g-2 mb-2"><div class="col-sm-6"><input class="form-control" name="name" maxlength="100" placeholder="Nama (opsional)" value="{{ old('name') }}"></div><div class="col-sm-6"><input class="form-control" type="email" name="email" placeholder="Email (opsional)" value="{{ old('email') }}"></div></div>
    <textarea class="form-control" name="message" id="message" rows="4" minlength="10" maxlength="1000" required placeholder="Tulis pesan (minimal 10 karakter)">{{ old('message') }}</textarea>
    <div class="text-end small text-secondary mb-3" id="count">0/1000</div>
    <input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
    <button class="btn btn-primary btn-lg w-100">Kirim pesan</button>
  </form>
</div></div></div></section>
<footer class="text-center py-4" style="background:#0B3B32;color:#fff;border-radius:42px 42px 0 0"><img src="{{ asset('assets/logo-light.svg') }}" alt="Patunganku" height="34"><div class="mt-2">&copy; {{ date('Y') }} Patunganku</div></footer>
</div>
@endsection
@push('scripts')
<script>
(() => {
    const $ = id => document.getElementById(id), fee = 20000, names = ['Alya', 'Bima', 'Citra', 'Dimas'], paid = new Set();
    names.forEach(name => {
        const b = document.createElement('button');
        const draw = () => {
            const ok = paid.has(name);
            b.setAttribute('aria-pressed', ok);
            b.innerHTML = `<b>${name}</b><span class="badge bg-${ok ? 'success' : 'danger'}">${ok ? 'LUNAS' : 'BELUM'}</span>`;
            $('saldo').textContent = 'Rp ' + (paid.size * fee).toLocaleString('id-ID');
            $('bar').style.width = paid.size / names.length * 100 + '%';
        };
        b.type = 'button';
        b.className = 'lp-row';
        b.onclick = () => { paid.has(name) ? paid.delete(name) : paid.add(name); draw(); };
        $('list').append(b);
        draw();
    });
    const steps = document.querySelectorAll('.lp-step-card');
    steps.forEach(s => s.onclick = () => steps.forEach(x => x.classList.toggle('on', x === s)));
    const hero = $('hero');
    hero.onpointermove = e => {
        const r = hero.getBoundingClientRect();
        hero.style.setProperty('--x', (e.clientX - r.left) + 'px');
        hero.style.setProperty('--y', (e.clientY - r.top) + 'px');
    };
    const count = () => $('count').textContent = $('message').value.length + '/1000';
    $('message').oninput = count;
    count();
    if ('IntersectionObserver' in window) {
        const seen = new IntersectionObserver(list => list.forEach(e => {
            if (e.isIntersecting) { e.target.classList.remove('wait'); seen.unobserve(e.target); }
        }), {threshold: .1});
        document.querySelectorAll('.reveal').forEach(el => { el.classList.add('wait'); seen.observe(el); });
    }
})();
</script>
@endpush
