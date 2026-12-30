<?php

return [
    'after_or_equal' => ':Attribute harus sama atau setelah :date.',
    'before_or_equal' => ':Attribute tidak boleh melewati hari ini.',
    'between' => ['numeric' => ':Attribute harus antara :min dan :max.'],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email.',
    'exists' => ':Attribute tidak ditemukan.',
    'file' => ':Attribute harus berupa berkas.',
    'in' => 'Pilihan :attribute tidak valid.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'max' => ['numeric' => ':Attribute maksimal :max.', 'string' => ':Attribute maksimal :max karakter.', 'file' => ':Attribute maksimal :max KB.'],
    'mimes' => ':Attribute harus berformat :values.',
    'mimetypes' => 'Jenis berkas :attribute tidak diizinkan.',
    'min' => ['numeric' => ':Attribute minimal :min.', 'string' => ':Attribute minimal :min karakter.'],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi untuk rentang khusus.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',
    'uploaded' => ':Attribute gagal diunggah. Periksa ukuran berkas.',

    'attributes' => [
        'name' => 'nama', 'password' => 'kata sandi', 'member_number' => 'nomor anggota',
        'class_or_division' => 'kelas atau divisi', 'whatsapp' => 'nomor WhatsApp',
        'join_date' => 'tanggal bergabung', 'month' => 'bulan', 'year' => 'tahun',
        'amount' => 'nominal', 'due_date' => 'jatuh tempo', 'proof' => 'bukti transfer',
        'payment_date' => 'tanggal pembayaran', 'transfer_amount' => 'nominal transfer',
        'transaction_date' => 'tanggal transaksi', 'category' => 'kategori',
        'description' => 'deskripsi', 'reason' => 'alasan', 'from' => 'tanggal awal', 'to' => 'tanggal akhir',
    ],
];
