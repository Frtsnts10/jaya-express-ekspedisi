<?php
// Katalog layanan: ikon (emoji), nama, deskripsi, tarif dasar per kg, estimasi hari.
return [
    'reguler' => ['icon' => '📦', 'name' => 'Reguler Darat', 'desc' => 'Pengiriman paket ekonomis via jalur darat untuk semua kota besar.', 'per_kg' => 6500,  'days' => '3–5'],
    'express' => ['icon' => '⚡', 'name' => 'Express Next Day', 'desc' => 'Tiba esok hari untuk rute Jawa dan Bali. Prioritas penanganan.', 'per_kg' => 14000, 'days' => '1–2'],
    'kargo'   => ['icon' => '🚛', 'name' => 'Kargo & Truk', 'desc' => 'Pengiriman barang besar dan curah: CDD, fuso, hingga trailer.', 'per_kg' => 2800,  'days' => '4–7'],
    'udara'   => ['icon' => '✈️', 'name' => 'Kargo Udara', 'desc' => 'Jangkau Kalimantan, Sulawesi, Papua dalam hitungan hari.', 'per_kg' => 24000, 'days' => '1–3'],
    'laut'    => ['icon' => '🚢', 'name' => 'Kargo Laut', 'desc' => 'Solusi hemat untuk muatan besar antar pulau, LCL maupun FCL.', 'per_kg' => 1900,  'days' => '7–14'],
    'gudang'  => ['icon' => '🏬', 'name' => 'Pergudangan', 'desc' => 'Penyimpanan, packing, dan fulfillment untuk toko online Anda.', 'per_kg' => 0,     'days' => '—'],
];
