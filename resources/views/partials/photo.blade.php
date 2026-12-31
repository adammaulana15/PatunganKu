<div class="card card-body mb-3 d-flex flex-row flex-wrap align-items-center gap-3" style="max-width:640px">
  @include('partials.avatar', ['size' => 96])
  <div>
    <h2 class="h5 mb-1">Foto profil</h2>
    <form method="post" action="{{ route('photo.update') }}" enctype="multipart/form-data" id="photo-form">
      @csrf
      <label class="btn btn-primary btn-sm">Pilih foto<input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" hidden></label>
    </form>
    @if (auth()->user()->photo_updated_at)
    <form method="post" action="{{ route('photo.destroy') }}" data-confirm="Hapus foto profil?" class="mt-2">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus foto</button></form>
    @endif
    <small class="d-block text-secondary mt-1">JPG, PNG, atau WebP. Foto otomatis dipotong persegi.</small>
  </div>
</div>
@push('scripts')
<script>
// Foto dikecilkan di browser agar database tetap hemat.
document.getElementById('photo').onchange = async e => {
    const input = e.target, file = input.files[0];
    if (!file) return;
    try {
        const image = await createImageBitmap(file), side = Math.min(image.width, image.height);
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = 320;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, 320, 320);
        ctx.drawImage(image, (image.width - side) / 2, (image.height - side) / 2, side, side, 0, 0, 320, 320);
        const blob = await new Promise(done => canvas.toBlob(done, 'image/jpeg', 0.85));
        const data = new DataTransfer();
        data.items.add(new File([blob], 'foto.jpg', {type: 'image/jpeg'}));
        input.files = data.files;
    } catch (error) {}
    document.getElementById('photo-form').submit();
};
</script>
@endpush
