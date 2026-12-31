@php($me = auth()->user())
<span class="avatar" style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ round($size * 0.42) }}px">
@if ($me->photo_updated_at)<img src="{{ route('photo.show') }}?v={{ strtotime($me->photo_updated_at) }}" alt="Foto {{ $me->name }}">
@else{{ mb_strtoupper(mb_substr($me->name, 0, 1)) }}@endif
</span>
