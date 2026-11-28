<?php
require __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';
$slides = [
    ['slide-1.jpg', 'Jaya Express Courier & Air Cargo Services: melayani kiriman darat, laut, dan udara'],
    ['slide-2.jpg', 'Jaya Express: Committed to Services. Jangan lupa, segera hubungi kami'],
    ['slide-3.jpg', 'Kami akan memberikan layanan yang terbaik untuk Anda'],
    ['slide-4.jpg', 'Jangkauan kota tujuan pengiriman Jaya Express di seluruh Indonesia'],
];
$years = (int)date('Y') - FOUNDED;
require __DIR__ . '/includes/header.php';
?>
<section class="carousel" data-carousel aria-roledescription="carousel" aria-label="Jaya Express">
  <div class="slides">
    <?php foreach ($slides as $i => [$file, $alt]): ?>
      <div class="slide<?= $i === 0 ? ' active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> dari <?= count($slides) ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
        <div class="slide-bg" style="background-image:url('assets/img/<?= e($file) ?>')" aria-hidden="true"></div>
        <img src="assets/img/<?= e($file) ?>" alt="<?= e($alt) ?>"<?= $i === 0 ? '' : ' loading="lazy"' ?>>
      </div>
    <?php endforeach; ?>
  </div>
  <button class="c-arrow prev" type="button" aria-label="Slide sebelumnya" data-prev>‹</button>
  <button class="c-arrow next" type="button" aria-label="Slide berikutnya" data-next>›</button>
  <div class="c-dots">
    <?php foreach ($slides as $i => $_): ?>
      <button type="button" aria-label="Ke slide <?= $i + 1 ?>"<?= $i === 0 ? ' class="active"' : '' ?> data-dot="<?= $i ?>"></button>
    <?php endforeach; ?>
  </div>
</section>

<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="pill">Sejak <?= FOUNDED ?> · Cengkareng, Jakarta Barat</span>
      <h1>Pengiriman <em>darat, laut, dan udara.</em></h1>
      <p class="lead">Kami hadir untuk memberikan pelayanan serta kemudahan bagi pelanggan dalam jasa pengiriman barang — dengan jaringan agen di berbagai kota dan harga yang kompetitif.</p>
      <div class="cta-row">
        <a class="btn" href="kontak.php">Hubungi Kami</a>
        <a class="btn btn-ghost" href="lacak.php">Lacak Kiriman</a>
      </div>
    </div>
    <form class="card track-card" action="lacak.php" method="get">
      <h3>Lacak kiriman</h3>
      <label for="resi">STT / Resi No</label>
      <input id="resi" name="resi" placeholder="Masukkan nomor STT/resi" required>
      <button class="btn block">Lacak</button>
    </form>
  </div>
</section>

<section class="stats">
  <div class="wrap grid-4">
    <div><b><?= $years ?>+ tahun</b><span>berpengalaman sejak <?= FOUNDED ?></span></div>
    <div><b>3 moda</b><span>darat · laut · udara</span></div>
    <div><b>4 maskapai</b><span>agen kargo mitra</span></div>
    <div><b>Door to Door</b><span>diantar sampai tujuan</span></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2>Layanan kami</h2>
    <p class="sub">Pilih moda pengiriman yang sesuai kebutuhan Anda.</p>
    <div class="grid-3">
      <?php foreach ($services as $s): ?>
        <article class="card service">
          <div class="ico"><?= $s['icon'] ?></div>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap split">
    <img class="photo" src="assets/img/door-to-door.jpg" alt="Layanan door to door: paket, kargo udara, dan truk pengiriman" loading="lazy" width="1280" height="720">
    <div class="prose">
      <h2>Door to Door Services</h2>
      <p>Kami didukung oleh tenaga profesional yang handal untuk masing-masing bidang. Demi memperluas jangkauan, kami telah menjalin kerja sama dengan beberapa agen serta pengantaran (delivery) di sejumlah daerah, kota, dan kabupaten di Indonesia untuk mendukung kecepatan serta ketepatan waktu penyampaian.</p>
      <a class="btn" href="tentang.php">Tentang Kami</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap cta-band">
    <div><h2>Ingin tahu tarif pengiriman?</h2><p>Hubungi kami di <?= e(SITE_PHONES[0]) ?> atau kirim pesan, kami bantu hitung.</p></div>
    <a class="btn" href="kontak.php">Hubungi Kami</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
