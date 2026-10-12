<?php
require __DIR__ . '/includes/config.php';
$shipments = require __DIR__ . '/data/shipments.php';
$pageTitle = 'Lacak Kiriman';

$resi = strtoupper(trim((string)($_GET['resi'] ?? '')));
$found = null;
$notFound = false;
if ($resi !== '') {
    if (preg_match('/^[A-Z0-9]{6,20}$/', $resi) && isset($shipments[$resi])) {
        $found = $shipments[$resi];
    } else {
        $notFound = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow">
    <h1>Lacak Kiriman</h1>
    <form class="card form inline" method="get">
      <input name="resi" value="<?= e($resi) ?>" placeholder="Masukkan nomor resi" required>
      <button class="btn">Lacak</button>
    </form>
    <p class="hint">Coba: <a href="?resi=JEX2026001">JEX2026001</a> · <a href="?resi=JEX2026002">JEX2026002</a></p>

    <?php if ($notFound): ?><div class="alert err">Resi <b><?= e($resi) ?></b> tidak ditemukan. Periksa kembali nomornya.</div><?php endif; ?>

    <?php if ($found): $events = array_reverse($found['events']); ?>
      <div class="card">
        <div class="track-head">
          <div><small>Resi</small><h3><?= e($resi) ?></h3></div>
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
