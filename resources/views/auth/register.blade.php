@extends('layouts.base')
@section('title', 'Daftar')
@section('body')
<div class="container py-5" style="max-width:480px"><div class="card card-body">
<h1 class="h4">Daftar</h1>
@include('partials.errors')
<form method="post" action="{{ route('register') }}">
@csrf
<div class="btn-group w-100 mb-3">
  <input type="radio" class="btn-check" name="type" id="join" value="join" @checked(old('type', 'join') === 'join')><label class="btn btn-outline-secondary" for="join">Gabung UKM (anggota)</label>
  <input type="radio" class="btn-check" name="type" id="create" value="create" @checked(old('type') === 'create')><label class="btn btn-outline-secondary" for="create">Buat UKM (bendahara)</label>
</div>
<div data-for="create">@include('partials.fields', ['fields' => [['organization_name','Nama UKM / kelas','text']]])</div>
<div data-for="join">@include('partials.fields', ['fields' => [['join_code','Kode gabung dari bendahara','text'], ['nim','NIM/NIS (opsional)','text'], ['class_or_division','Kelas atau divisi','text'], ['whatsapp','Nomor WhatsApp','tel']]])</div>
@include('partials.fields', ['fields' => [['name','Nama lengkap','text'], ['email','Email','email'], ['password','Password (min. 8)','password'], ['password_confirmation','Ulangi password','password']]])
<button class="btn btn-primary w-100">Daftar</button>
</form>
<a class="mt-3 text-center" href="{{ route('login') }}">Sudah punya akun? Login</a>
</div></div>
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
