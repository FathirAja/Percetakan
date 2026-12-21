<?php

return [
    'brand' => 'ForIT',
    'company' => 'PT Foritasta Solusindo',
    'sales_phone' => '0821-1900-1500',
    'sales_wa' => '6282119001500',
    'support_phone' => '0811-208-446',
    'email' => 'sales@foritasta.com',
    'instagram' => '@foritastasolusindo',
    'address' => 'Komplek Leuwigajah Permai Jl. Kenanga No. 9, Leuwigajah, Kec. Cimahi Selatan, Kota Cimahi, Jawa Barat 40532',

    // ponytail: static mock couriers for local dev; swap with RajaOngkir API client in Checkout
    'couriers' => [
        'jne_reg' => ['label' => 'JNE Reguler (2-3 hari)', 'cost' => 18000],
        'jne_yes' => ['label' => 'JNE YES (1 hari)', 'cost' => 32000],
        'sicepat_reg' => ['label' => 'SiCepat REG (2-3 hari)', 'cost' => 16000],
        'pickup' => ['label' => 'Ambil di Workshop Cimahi', 'cost' => 0],
    ],

    'order_statuses' => [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_cek_file' => 'Menunggu Cek File',
        'produksi' => 'Dalam Produksi',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ],
];
