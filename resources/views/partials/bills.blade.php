@php($mode = $mode ?? null)
<div class="card table-responsive mb-3"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Anggota</th><th>Iuran</th><th>Periode</th><th>Nominal</th><th>Jatuh tempo</th><th>Status</th><th>Keterangan</th></tr></thead>
<tbody>
@forelse ($rows as $bill)
<tr><td>{{ $bill->member->user->name }}</td><td>{{ $bill->type?->name }}</td><td>{{ $bill->periodLabel() }}</td><td class="text-nowrap">@rp($bill->amount)</td><td>{{ $bill->due_date->format('d-m-Y') }}</td>
<td><span class="badge bg-{{ $bill->status === 'paid' ? 'success' : ($bill->status === 'pending' ? 'warning text-dark' : 'danger') }}">{{ $bill->statusLabel() }}</span></td>
<td class="text-nowrap">
  @if ($bill->rejection_reason)<small class="d-block text-danger">{{ $bill->rejection_reason }}</small>@endif
  @if ($mode === 'admin' && $bill->status === 'unpaid')
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.bills.edit', $bill) }}">Edit</a>
  <form class="d-inline" method="post" action="{{ route('admin.bills.destroy', $bill) }}" data-confirm="Hapus tagihan?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  @elseif ($mode === 'payment' || ($mode === 'admin' && $bill->payment_date))
  <a class="btn btn-sm btn-primary" href="{{ route('admin.payments.show', $bill) }}">Detail</a>
  @elseif ($mode === 'member' && $bill->status === 'unpaid')
  <a class="btn btn-sm btn-primary" href="{{ route('member.pay.form', $bill) }}">Bayar</a>
  @endif
  @if ($mode === 'member' && $bill->payment_proof)<a href="{{ route('payment-proofs.show', $bill) }}" target="_blank">Bukti</a>@endif
</td></tr>
@empty
<tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data.</td></tr>
@endforelse
</tbody></table></div>
