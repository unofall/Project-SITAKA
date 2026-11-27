<?php

return [
    'pembayaran' => [
        // Jangan menonaktifkan demo sebelum semua data resmi dikonfirmasi.
        'demo' => env('PPDB_PEMBAYARAN_DEMO', true),
        'bank' => env('PPDB_BANK', 'Bank Contoh'),
        'rekening' => env('PPDB_REKENING', 'XXXX-XXXX-XXXX'),
        'atas_nama' => env('PPDB_ATAS_NAMA', 'TK Ade Irma (contoh)'),
        'nominal' => env('PPDB_NOMINAL', null),
    ],
];
