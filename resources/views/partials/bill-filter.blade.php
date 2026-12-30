<form class="d-flex flex-wrap gap-2 mb-3">
<input class="form-control w-auto" type="number" name="month" min="1" max="12" placeholder="Bulan" value="{{ request('month') }}">
<input class="form-control w-auto" type="number" name="year" placeholder="Tahun" value="{{ request('year') }}">
<select class="form-select w-auto" name="status"><option value="">Semua status</option>@foreach (['unpaid'=>'Belum Dibayar','pending'=>'Menunggu','paid'=>'Lunas'] as $k => $v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
<select class="form-select w-auto" name="type"><option value="">Semua iuran</option>@foreach (\App\Models\DuesType::orderBy('name')->get() as $d)<option value="{{ $d->id }}" @selected(request('type') == $d->id)>{{ $d->name }}</option>@endforeach</select>
<button class="btn btn-outline-secondary">Filter</button></form>
