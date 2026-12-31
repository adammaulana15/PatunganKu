@extends('super.layout')
@section('title', 'Ringkasan')
@section('content')
@include('partials.stats', ['stats' => ['Pengguna' => $users, 'Kelompok' => $groups, 'Online sekarang' => $online, 'Total halaman dibuka' => number_format($totalViews, 0, ',', '.'), 'Ruang bukti transfer' => $proofMb.' MB']])
<div class="card table-responsive"><table class="table mb-0"><tr><th>Tanggal</th><th>Pengunjung</th><th>Halaman dibuka</th></tr>
@forelse ($visits as $v)<tr><td>{{ \Illuminate\Support\Carbon::parse($v->day)->format('d-m-Y') }}</td><td>{{ $v->visitors }}</td><td>{{ $v->views }}</td></tr>
@empty <tr><td colspan="3">Belum ada kunjungan.</td></tr> @endforelse</table></div>
@endsection
