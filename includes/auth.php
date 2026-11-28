<?php
declare(strict_types=1);

// Login admin satu akun, stateless (cookie bertanda tangan HMAC), cocok untuk serverless.
// Env: ADMIN_USER, ADMIN_PASSWORD_HASH (password_hash), ADMIN_SECRET.

const ADMIN_COOKIE = 'je_admin';
const ADMIN_TTL = 28800; // 8 jam

function admin_secret(): string
{
    return (string)getenv('ADMIN_SECRET');
}

function admin_configured(): bool
{
    return admin_secret() !== '' && getenv('ADMIN_USER') && getenv('ADMIN_PASSWORD_HASH');
}

function admin_sign(string $exp): string
{
    return hash_hmac('sha256', 'admin|' . $exp, admin_secret());
}

function admin_logged_in(): bool
{
    if (!admin_configured()) {
        return false; // gagal tertutup bila belum dikonfigurasi
    }
    $tok = $_COOKIE[ADMIN_COOKIE] ?? '';
    if (!is_string($tok) || !str_contains($tok, '.')) {
        return false;
    }
    [$exp, $sig] = explode('.', $tok, 2);
    return ctype_digit($exp) && (int)$exp > time() && hash_equals(admin_sign($exp), $sig);
}

function admin_cookie(string $value, int $expires): void
{
    $https = !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    setcookie(ADMIN_COOKIE, $value, [
        'expires' => $expires, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function admin_login(string $user, string $pass): bool
{
    if (!admin_configured()) {
        return false;
    }
    // Selalu jalankan kedua pemeriksaan agar waktu respons tidak membocorkan username.
    $okUser = hash_equals((string)getenv('ADMIN_USER'), $user);
    $okPass = password_verify($pass, (string)getenv('ADMIN_PASSWORD_HASH'));
    if (!($okUser && $okPass)) {
        usleep(random_int(300000, 600000));
        return false;
    }
    $exp = (string)(time() + ADMIN_TTL);
    admin_cookie($exp . '.' . admin_sign($exp), (int)$exp);
    return true;
}

function admin_logout(): void
{
    admin_cookie('', time() - 3600);
}

function admin_require(): void
{
    if (!admin_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}
