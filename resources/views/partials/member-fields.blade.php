@php($m = $member ?? null)
@include('partials.form', ['fields' => [
['name','Nama lengkap','text',$m?->user->name], ['email','Email','email',$m?->user->email], ['password',$m ? 'Password baru (opsional)' : 'Password','password'],
['member_number','Nomor anggota','text',$m?->member_number], ['nim','NIM/NIS (opsional)','text',$m?->nim], ['class_or_division','Kelas atau divisi','text',$m?->class_or_division],
['whatsapp','Nomor WhatsApp','tel',$m?->whatsapp], ['join_date','Tanggal bergabung','date',$m?->join_date->format('Y-m-d') ?? date('Y-m-d')],
['status','Status','select',$m?->status,['active'=>'Aktif','inactive'=>'Nonaktif']]]])
