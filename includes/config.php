<?php
declare(strict_types=1);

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

// Stateless CSRF token (serverless has no shared session storage): "<time>.<hmac>"
function csrf_secret(): string
{
    return getenv('CSRF_SECRET') ?: 'change-me-set-CSRF_SECRET-env';
}

function csrf_token(): string
{
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t, csrf_secret());
}

function csrf_valid(?string $token): bool
{
    if (!is_string($token) || !str_contains($token, '.')) {
        return false;
    }
    [$t, $sig] = explode('.', $token, 2);
    return ctype_digit($t)
        && (time() - (int)$t) < 7200
        && hash_equals(hash_hmac('sha256', $t, csrf_secret()), $sig);
}

function rupiah(int $n): string
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}
