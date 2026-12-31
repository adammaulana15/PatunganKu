@extends('layouts.base')
@section('title', 'Beranda')
@section('body')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
<style>
html{scroll-behavior:smooth}
.lp{font-family:'Plus Jakarta Sans',sans-serif;overflow-x:hidden}
.lp h1,.lp h2{font-weight:800;letter-spacing:-.02em}
.lp section{scroll-margin-top:80px}
.lp-nav{position:sticky;top:0;z-index:30;background:#ffffffcc;backdrop-filter:blur(14px)}
.lp-hero{color:#fff;padding:5rem 0 6rem;background:radial-gradient(circle at var(--x,100%) var(--y,100%),#F4B74055,transparent 35%),radial-gradient(circle at 90% 0,#17A97899,transparent 55%),#0B3B32;border-radius:0 0 42px 42px}
.lp-hero h1{font-size:clamp(2.3rem,5.4vw,4rem);line-height:1.08}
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
    <p class="fs-5 my-4" style="max-width:36rem">Sistem pencatatan kas dan iuran anggota yang membantu organisasi mengelola keuangan secara digital, praktis, dan transparan.</p>
    <a class="btn btn-lg btn-warning fw-bold" href="{{ route('register') }}">Buat kelompok gratis</a>
    <a class="btn btn-lg btn-outline-light ms-1" href="#cara">Lihat cara kerja</a>
  </div>
  <div class="col-lg-5"><div class="lp-glass">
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

<section class="container py-5 text-center reveal" id="cara"><h2 class="mb-4">Cara kerja</h2>
  <div class="d-flex flex-wrap justify-content-center gap-2" id="steps">
    <button class="lp-step on" data-t="Pengelola mendaftarkan kelompok, mendapat kode gabung, lalu membagikannya kepada anggota.">1. Buat kelompok</button>
    <button class="lp-step" data-t="Pengelola membuat iuran beserta nominal per orang. Anggota melihat tagihannya masing-masing.">2. Buat iuran</button>
    <button class="lp-step" data-t="Anggota mentransfer lalu mengunggah bukti. Setelah disetujui, saldo bertambah otomatis.">3. Bayar dan verifikasi</button>
  </div>
  <p class="lp-card fs-5 mt-4 mx-auto" id="stepText" aria-live="polite" style="max-width:42rem">Pengelola mendaftarkan kelompok, mendapat kode gabung, lalu membagikannya kepada anggota.</p>
</section>

<section class="container py-5 reveal"><h2 class="text-center mb-4">Manfaat</h2><div class="row g-4">
  <div class="col-md-6"><div class="lp-card"><h3 class="h5 fw-bold">Untuk pengelola</h3><p class="mb-0">Tanpa rekap manual. Tunggakan terlihat dan dapat diingatkan lewat WhatsApp.</p></div></div>
  <div class="col-md-6"><div class="lp-card"><h3 class="h5 fw-bold">Untuk anggota</h3><p class="mb-0">Status pembayaran dan penggunaan kas dapat dipantau kapan saja.</p></div></div>
</div>
<details class="lp-card mt-4"><summary class="fw-bold">Berapa lama data disimpan?</summary><p class="mb-0 mt-2">Akun dan data kelompok dihapus setelah 6 bulan. Pengelola sebaiknya mengunduh laporan sebelum tanggal tersebut.</p></details></section>

<section class="container py-5 reveal" id="masukan"><div class="lp-card mx-auto" style="max-width:640px">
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
</div></section>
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
    const steps = document.querySelectorAll('.lp-step');
    steps.forEach(s => s.onclick = () => {
        steps.forEach(x => x.classList.toggle('on', x === s));
        $('stepText').textContent = s.dataset.t;
    });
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
