<!doctype html><html><head><meta charset="utf-8"><style>body{font:12px DejaVu Sans}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:4px}.r{text-align:right}</style></head><body>
<h2>Laporan Keuangan</h2><p>{{ $organization?->name }}<br>Periode: {{ $from->format('d-m-Y') }} s.d. {{ $to->format('d-m-Y') }}<br>Dibuat: {{ now()->format('d-m-Y H:i') }}</p>
<table><tr><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th>Nominal</th></tr>
@forelse ($transactions as $t)<tr><td>{{ $t->transaction_date->format('d-m-Y') }}</td><td>{{ $t->description }}</td><td>{{ $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td><td class="r">@rp($t->amount)</td></tr>
@empty <tr><td colspan="4">Tidak ada transaksi.</td></tr> @endforelse</table>
<h3>Rekap per iuran (semua periode)</h3><table><tr><th>Iuran</th><th>Lunas</th><th>Terkumpul</th><th>Belum terbayar</th></tr>
@foreach ($summary as $d)<tr><td>{{ $d->name }}</td><td>{{ $d->paid_count }} / {{ $d->bills_count }}</td><td class="r">@rp($d->collected)</td><td class="r">@rp($d->outstanding)</td></tr>@endforeach</table>
<p>Total pemasukan: @rp($income)<br>Total pengeluaran: @rp($expense)<br><b>Saldo kas saat ini: @rp($balance)</b></p></body></html>
