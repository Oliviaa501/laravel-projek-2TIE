<?php

return [
    'nama'      => 'Warung Bu Ita',
    'alamat'    => 'Jl. Melati No. 12',
    'jam_buka'  => '07.00 sampai 20.00',
    'wa'        => '6281200000000',   // format internasional, tanpa + dan tanpa 0 di depan
    'wa_tampil' => '0812-0000-0000',
    'ongkir'    => 5000,
    'jam_ambil' => ['16.00', '17.00', '18.00'],
    'metode_bayar' => [
        'Tunai saat ambil' => 'Bayar langsung di warung',
        'Transfer bank'    => 'Konfirmasi lewat WhatsApp',
        'QRIS'             => 'Scan di warung atau kirim bukti',
    ],
];
