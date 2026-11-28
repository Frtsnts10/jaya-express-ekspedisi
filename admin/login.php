<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

if (admin_logged_in()) {
    header('Location: /admin/index.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi tidak valid, muat ulang halaman.';
    } elseif (!admin_configured()) {
        $error = 'Admin belum dikonfigurasi (ADMIN_USER, ADMIN_PASSWORD_HASH, ADMIN_SECRET).';
    } elseif (admin_login((string)($_POST['user'] ?? ''), (string)($_POST['pass'] ?? ''))) {
        header('Location: /admin/index.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

$base = '/';
$noindex = true;
$bodyClass = 'fit';
$pageTitle = 'Login Admin';
require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="wrap narrow-sm">
    <h1 class="center">Login Admin</h1>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <form class="card form" method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label>Username<input name="user" autocomplete="username" required autofocus></label>
      <label>Password<input name="pass" type="password" autocomplete="current-password" required></label>
      <button class="btn block">Masuk</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
