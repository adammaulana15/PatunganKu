@php($t = $transaction ?? null)
@include('partials.form', ['fields' => [['transaction_date','Tanggal','date',$t?->transaction_date->format('Y-m-d') ?? date('Y-m-d')], ['type','Jenis','select',$t?->type,['income'=>'Pemasukan','expense'=>'Pengeluaran']], ['category','Kategori','text',$t?->category], ['description','Deskripsi','text',$t?->description], ['amount','Nominal','number',$t?->amount]]])
