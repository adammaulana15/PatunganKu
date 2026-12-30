<div class="card card-body" style="max-width:640px">
  <form method="post" action="{{ $action }}" enctype="multipart/form-data">
    @csrf @method($method ?? 'POST')
    @include('partials.fields')
    <button class="btn btn-primary">{{ $button ?? 'Simpan' }}</button>
    <a class="btn btn-light" href="{{ url()->previous() }}">Kembali</a>
  </form>
</div>
