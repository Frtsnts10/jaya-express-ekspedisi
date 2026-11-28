<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

const SITE_NAME = 'Jaya Express';
const COMPANY = 'PT. Jaya Express';
const SITE_TAGLINE = 'Courier & Air Cargo Services — pengiriman darat, laut, dan udara';
const FOUNDED = 2000;
const SITE_PHONES = ['021-5406181', '021-54395344', '021-5448127'];
const SITE_EMAIL = 'inquire@jaya-express.com';
const SITE_ADDRESS = 'Jl. Nirmala Raya No. 37, Cengkareng Barat, Jakarta Barat';
const BRANCH_ADDRESS = 'Jl. Lautze Raya No. 1';
const BRANCH_PHONE = '0812 9048 4822';

const NAV = [
    'index.php'   => 'Beranda',
    'tentang.php' => 'Tentang Kami',
    'layanan.php' => 'Layanan',
    'lacak.php'   => 'Lacak Kiriman',
    'syarat.php'  => 'Syarat & Ketentuan',
    'kontak.php'  => 'Kontak',
];

/** URL dasar situs untuk tautan absolut (QR). Set env SITE_URL, mis. https://jaya-express.com */
function site_url(): string
{
    $env = trim((string)getenv('SITE_URL'));
    if ($env !== '') {
        return rtrim($env, '/');
    }
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if (!preg_match('/^[A-Za-z0-9.-]+(:\d{1,5})?$/', $host)) {
        return 'https://jaya-express.com';
    }
    $https = !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https://' : 'http://') . $host;
}

function tel(string $n): string
{
    return 'tel:+62' . ltrim(preg_replace('/\D/', '', $n), '0');
}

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
