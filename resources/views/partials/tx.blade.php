<div class="card table-responsive mb-3"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th class="text-end">Nominal</th>@if (!empty($actions))<th>Aksi</th>@endif</tr></thead>
<tbody>
@forelse ($rows as $t)
<tr><td>{{ $t->transaction_date->format('d-m-Y') }}</td><td>{{ $t->description }}</td>
<td><span class="badge bg-{{ $t->type === 'income' ? 'success' : 'danger' }}">{{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</span></td>
<td class="text-end text-nowrap">@rp($t->amount)</td>
@if (!empty($actions))<td class="text-nowrap">
  @if (!$t->dues_bill_id)
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.transactions.edit', $t) }}">Edit</a>
  <form class="d-inline" method="post" action="{{ route('admin.transactions.destroy', $t) }}" data-confirm="Hapus transaksi?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  @else <small class="text-secondary">Otomatis</small> @endif
</td>@endif</tr>
@empty
<tr><td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
@endforelse
</tbody></table></div>
