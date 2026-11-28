<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/store.php';
require __DIR__ . '/../includes/ui.php';
admin_require();

$stt = strtoupper(trim((string)($_GET['stt'] ?? '')));
$s = null;
if (preg_match(STT_PATTERN, $stt)) {
    try {
        $s = shipment_find($stt);
    } catch (Throwable $ex) {
        error_log('admin print: ' . $ex->getMessage());
    }
}
if (!$s) {
    http_response_code(404);
    echo 'Resi tidak ditemukan. <a href="/admin/index.php">Kembali</a>';
    exit;
}
$url = site_url() . '/lacak.php?resi=' . rawurlencode($s['stt']);
$first = $s['events'][0]['at'] ?? $s['created_at'];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>STT <?= e($s['stt']) ?> · <?= e(COMPANY) ?></title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>@page{size:105mm 148mm;margin:0}</style>
</head>
<body class="label-page">
<div class="print-bar">
  <a href="/admin/shipment.php?stt=<?= e(rawurlencode($s['stt'])) ?>">← Kembali</a>
  <button class="btn btn-sm" type="button" data-print>🖨 Cetak</button>
  <small>Ukuran label A6 (105 × 148 mm). Pada dialog cetak, matikan “Header dan footer”.</small>
</div>
<div class="label">
  <div class="label-head">
    <img src="/assets/img/logo.png" alt="<?= e(COMPANY) ?>">
    <span>Courier &amp; Air Cargo Services<br><?= e(SITE_PHONES[0]) ?></span>
  </div>
  <small style="margin-top:4mm">STT / Resi</small>
  <div class="label-stt"><?= e($s['stt']) ?></div>
  <div class="label-qr">
    <div data-qr="<?= e($url) ?>"><noscript><?= e($url) ?></noscript></div>
    <p><b>Pindai untuk melacak kiriman</b><br>atau buka alamat di bawah.</p>
  </div>
  <dl>
    <dt>Layanan</dt><dd><?= e(SERVICES[$s['service']] ?? $s['service']) ?></dd>
    <dt>Asal</dt><dd><?= e($s['origin']) ?></dd>
    <dt>Tujuan</dt><dd><?= e($s['destination']) ?></dd>
    <dt>Pengirim</dt><dd><?= e($s['sender'] !== '' ? $s['sender'] : '—') ?></dd>
    <dt>Penerima</dt><dd><?= e($s['receiver']) ?></dd>
    <?php if ($s['weight_kg'] !== null): ?><dt>Berat</dt><dd><?= e(rtrim(rtrim(number_format($s['weight_kg'], 2, ',', ''), '0'), ',')) ?> kg</dd><?php endif; ?>
    <dt>Diterima</dt><dd><?= e($first !== '' ? tgl($first) : '—') ?></dd>
  </dl>
  <div class="label-foot">Lacak: <?= e($url) ?></div>
</div>
<script src="/assets/js/vendor/qrcode.js"></script>
<script src="/assets/js/print.js"></script>
</body>
</html>
