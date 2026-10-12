<?php
// Data contoh pelacakan. Ganti dengan query database pada produksi.
return [
    'JEX2026001' => [
        'service' => 'Express Next Day', 'from' => 'Jakarta', 'to' => 'Surabaya', 'receiver' => 'PT Maju Bersama',
        'events' => [
            ['2026-10-10 09:15', 'Paket diterima di gerai Jakarta Utara', 'Jakarta'],
            ['2026-10-10 18:40', 'Tiba di hub sortir Cakung', 'Jakarta'],
            ['2026-10-11 05:30', 'Berangkat menuju Surabaya', 'Jakarta'],
            ['2026-10-12 07:10', 'Tiba di hub Surabaya, siap diantar kurir', 'Surabaya'],
        ],
        'done' => false,
    ],
    'JEX2026002' => [
        'service' => 'Reguler Darat', 'from' => 'Bandung', 'to' => 'Medan', 'receiver' => 'Siti Rahma',
        'events' => [
            ['2026-10-05 10:00', 'Paket diterima di gerai Bandung', 'Bandung'],
            ['2026-10-08 14:20', 'Transit di Palembang', 'Palembang'],
            ['2026-10-11 16:45', 'Paket diterima oleh Siti Rahma', 'Medan'],
        ],
        'done' => true,
    ],
];
