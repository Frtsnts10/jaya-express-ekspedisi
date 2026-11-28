<?php
require __DIR__ . '/includes/config.php';
$shipments = require __DIR__ . '/data/shipments.php';
$bodyClass = 'fit';
$pageTitle = 'Lacak Kiriman';

$resi = strtoupper(trim((string)($_GET['resi'] ?? '')));
$found = null;
$notFound = false;
if ($resi !== '') {
    if (preg_match('/^[A-Z0-9\-\/]{4,30}$/', $resi) && isset($shipments[$resi])) {
        $found = $shipments[$resi];
    } else {
        $notFound = true;
    }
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
      <div class="alert err">Status untuk nomor <b><?= e($resi) ?></b> belum tersedia secara online. Hubungi kami di <a href="<?= e(tel(SITE_PHONES[0])) ?>"><?= e(SITE_PHONES[0]) ?></a> dengan menyebutkan nomor STT/resi Anda.</div>
    <?php endif; ?>

    <?php if ($found): $events = array_reverse($found['events']); ?>
      <div class="card">
        <div class="track-head">
          <div><small>STT / Resi</small><h3><?= e($resi) ?></h3></div>
          <span class="badge <?= $found['done'] ? 'ok' : 'go' ?>"><?= $found['done'] ? 'Terkirim' : 'Dalam perjalanan' ?></span>
        </div>
        <p><?= e($found['service']) ?> · <?= e($found['from']) ?> → <?= e($found['to']) ?> · Penerima: <?= e($found['receiver']) ?></p>
        <ul class="timeline">
          <?php foreach ($events as $i => [$time, $desc, $loc]): ?>
            <li class="<?= $i === 0 ? 'now' : '' ?>"><time><?= e(date('d M Y, H:i', strtotime($time))) ?></time><b><?= e($desc) ?></b><span><?= e($loc) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
