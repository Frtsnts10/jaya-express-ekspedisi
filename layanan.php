<?php
require __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';
$bodyClass = 'fit';
$pageTitle = 'Layanan';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Layanan</h1>
    <p class="sub">Pengiriman via udara, laut, dan darat.</p>
    <div class="grid-3">
      <?php foreach ($services as $s): ?>
        <article class="card service">
          <div class="ico"><?= $s['icon'] ?></div>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="sub" style="margin-top:1.5rem">Untuk tarif dan estimasi waktu, silakan <a href="kontak.php"><b>hubungi kami</b></a>.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
