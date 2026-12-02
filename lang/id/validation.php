<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'boolean' => ':Attribute harus aktif atau nonaktif.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date_format' => 'Format :attribute harus :format.',
    'before_or_equal' => ':Attribute harus sebelum atau sama dengan :date.',
    'email' => 'Masukkan alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'numeric' => ':Attribute harus berupa angka.',
    'lowercase' => ':Attribute harus menggunakan huruf kecil.',
    'max' => ['numeric' => ':Attribute maksimal :max.', 'string' => ':Attribute maksimal :max karakter.'],
    'min' => ['numeric' => ':Attribute minimal :min.', 'string' => ':Attribute minimal :min karakter.'],
    'regex' => 'Gunakan huruf, angka, dan tanda hubung untuk kode ruangan.',
    'unique' => ':Attribute sudah digunakan.',
    'attributes' => [
        'name' => 'nama',
        'password' => 'kata sandi',
        'jam_mulai' => 'jam mulai',
        'harga_per_jam' => 'tarif per jam',
        'harga_tampil' => 'tarif konfirmasi',
        'tipe_ruangan_id' => 'tipe ruangan',
        'aktif' => 'status',
        'kode' => 'kode ruangan',
    ],
];
