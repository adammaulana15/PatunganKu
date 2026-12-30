<div class="row g-3 mb-3">
@foreach ($stats as $label => $value)
  <div class="col-sm-6 col-xl-4"><div class="card card-body h-100"><small class="text-secondary">{{ $label }}</small><div class="fs-4 fw-bold">{{ $value }}</div></div></div>
@endforeach
</div>
