<?php
require __DIR__ . '/includes/config.php';
$bodyClass = 'fit';
$pageTitle = 'Kontak';
$ok = false;
$errors = [];
$in = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($in as $k => $_) {
        $in[$k] = trim((string)($_POST[$k] ?? ''));
    }
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors[] = 'Sesi tidak valid, muat ulang halaman.';
    }
    if (($_POST['website'] ?? '') !== '') { // honeypot
        $errors[] = 'Terdeteksi spam.';
    }
    if (mb_strlen($in['name']) < 2 || mb_strlen($in['name']) > 80) $errors[] = 'Nama wajib diisi (2–80 karakter).';
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $in['phone'])) $errors[] = 'Nomor telepon tidak valid.';
    if (mb_strlen($in['message']) < 10 || mb_strlen($in['message']) > 2000) $errors[] = 'Pesan minimal 10 karakter.';

    if (!$errors) {
        $line = json_encode(['at' => date('c')] + $in, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        // Serverless disk is read-only: log to stdout/stderr (visible in Vercel logs).
        // Replace with email (SMTP/Resend) or a database for production.
        error_log('KONTAK ' . trim($line));
        @file_put_contents(__DIR__ . '/storage/messages.jsonl', $line, FILE_APPEND | LOCK_EX);
        $ok = true;
        $in = array_fill_keys(array_keys($in), '');
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap grid-2">
    <div>
      <h1>Hubungi kami</h1>
      <p class="sub">Tim kami siap membantu pertanyaan tarif, pengiriman, dan klaim.</p>
      <p><b>Kantor Pusat</b><br><?= e(SITE_ADDRESS) ?></p>
      <p><b>Telepon</b><br><?php foreach (SITE_PHONES as $n): ?><a href="<?= e(tel($n)) ?>"><?= e($n) ?></a><br><?php endforeach; ?></p>
      <p><b>Email</b><br><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
      <p><b>Kantor Cabang</b><br><?= e(BRANCH_ADDRESS) ?><br><a href="<?= e(tel(BRANCH_PHONE)) ?>"><?= e(BRANCH_PHONE) ?></a></p>
    </div>
    <div>
      <?php if ($ok): ?><div class="alert okay">Terima kasih! Pesan Anda sudah kami terima.</div><?php endif; ?>
      <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
      <form class="card form" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="row">
          <label>Nama<input name="name" value="<?= e($in['name']) ?>" required></label>
          <label>Telepon<input name="phone" value="<?= e($in['phone']) ?>" required></label>
        </div>
        <label>Email<input name="email" type="email" value="<?= e($in['email']) ?>" required></label>
        <label>Pesan<textarea name="message" rows="4" required><?= e($in['message']) ?></textarea></label>
        <button class="btn block">Kirim pesan</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
