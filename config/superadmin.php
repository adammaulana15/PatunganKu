<?php

// Nilai diambil dari variabel lingkungan agar tidak ikut tersimpan di GitHub.
return [
    'id' => env('SUPERADMIN_ID'),
    'password_hash' => env('SUPERADMIN_PASSWORD_HASH'),
];
