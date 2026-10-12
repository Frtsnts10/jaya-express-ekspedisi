<?php
declare(strict_types=1);

session_start();

const SITE_NAME = 'Jaya Express';
const SITE_TAGLINE = 'Ekspedisi cepat, aman, dan transparan ke seluruh Indonesia';
const SITE_PHONE = '+62 21 5000 1234';
const SITE_WA = '6281234567890';
const SITE_EMAIL = 'halo@jaya-express.example';
const SITE_ADDRESS = 'Jl. Raya Cakung Cilincing No. 88, Jakarta Utara';

const NAV = [
    'index.php'   => 'Beranda',
    'layanan.php' => 'Layanan',
    'tarif.php'   => 'Cek Tarif',
    'lacak.php'   => 'Lacak Kiriman',
    'kontak.php'  => 'Kontak',
];

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $t): bool
{
    return is_string($t) && hash_equals($_SESSION['csrf'] ?? '', $t);
}

function rupiah(int $n): string
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}
