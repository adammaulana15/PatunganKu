@php($type = $type ?? 'text')
<div class="mb-3">
  <label class="form-label fw-semibold" for="{{ $name }}">{{ $label }}</label>
  <div class="au-input">
    <input class="form-control @error($name) is-invalid @enderror" type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($name) }}" placeholder="{{ $hint ?? '' }}">
    @if ($type === 'password')
    <button type="button" class="au-eye" aria-label="Lihat password"><i data-lucide="eye"></i><i data-lucide="eye-off" class="d-none"></i></button>
    @endif
  </div>
</div>
