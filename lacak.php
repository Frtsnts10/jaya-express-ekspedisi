<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/store.php';
require __DIR__ . '/includes/ui.php';
$bodyClass = 'fit';
$pageTitle = 'Lacak Kiriman';

$resi = strtoupper(trim((string)($_GET['resi'] ?? '')));
$found = null;
$notFound = false;
$failed = false;
if ($resi !== '') {
    if (preg_match(STT_PATTERN, $resi)) {
        try {
            $found = shipment_find($resi);
        } catch (Throwable $ex) {
            error_log('lacak: ' . $ex->getMessage());
            $failed = true;
        }
    }
    $notFound = !$found && !$failed;
}
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow">
    <h1 class="center">Lacak Kiriman</h1>
    <form class="card form inline" method="get">
      <input name="resi" value="<?= e($resi) ?>" placeholder="STT / Resi No" required>
      <button class="btn">Lacak</button>
    </form>

    <?php if ($notFound): ?>
      <div class="alert err">Nomor <b><?= e($resi) ?></b> tidak ditemukan. Periksa kembali nomornya, atau hubungi kami di <a href="<?= e(tel(SITE_PHONES[0])) ?>"><?= e(SITE_PHONES[0]) ?></a>.</div>
    <?php endif; ?>
    <?php if ($failed): ?>
      <div class="alert err">Layanan pelacakan sedang bermasalah. Coba lagi sebentar atau hubungi kami di <a href="<?= e(tel(SITE_PHONES[0])) ?>"><?= e(SITE_PHONES[0]) ?></a>.</div>
    <?php endif; ?>

    <?php if ($found): ?>
      <div class="card">
        <div class="track-head">
          <div><small>STT / Resi</small><h3><?= e($found['stt']) ?></h3></div>
          <?= status_badge($found) ?>
        </div>
        <p><?= e(SERVICES[$found['service']] ?? $found['service']) ?> · <?= e($found['origin']) ?> → <?= e($found['destination']) ?><?= $found['receiver'] !== '' ? ' · Penerima: ' . e($found['receiver']) : '' ?></p>
        <?php if ($found['events']): render_timeline($found['events']); else: ?>
          <p class="hint">Belum ada pembaruan status.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
