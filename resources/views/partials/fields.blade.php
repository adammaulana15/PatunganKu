@foreach ($fields as $f)
@php([$name, $label, $type, $value] = array_pad($f, 4, null))
<div class="mb-3">
  <label class="form-label" for="{{ $name }}">{{ $label }}</label>
  @if ($type === 'select')
  <select class="form-select" name="{{ $name }}" id="{{ $name }}">
    @foreach ($f[4] as $key => $text)<option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>@endforeach
  </select>
  @else
  <input class="form-control" type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ in_array($type, ['password','file']) ? '' : old($name, $value) }}">
  @endif
</div>
@endforeach
