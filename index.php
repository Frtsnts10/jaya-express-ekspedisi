<?php
require __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="pill">Melayani 34 provinsi</span>
      <h1>Kirim barang, <em>tanpa drama.</em></h1>
      <p class="lead">Dari paket kecil hingga muatan truk — Jaya Express menjemput, mengirim, dan melaporkan posisi barang Anda secara real-time.</p>
      <div class="cta-row">
        <a class="btn" href="tarif.php">Cek Tarif</a>
        <a class="btn btn-ghost" href="lacak.php">Lacak Kiriman</a>
      </div>
    </div>
    <form class="card track-card" action="lacak.php" method="get">
      <h3>Lacak resi cepat</h3>
      <label for="resi">Nomor resi</label>
      <input id="resi" name="resi" placeholder="contoh: JEX2026001" required>
      <button class="btn block">Lacak sekarang</button>
    </form>
  </div>
</section>

<section class="stats">
  <div class="wrap grid-4">
    <div><b>12 rb+</b><span>paket / hari</span></div>
    <div><b>480</b><span>kota terjangkau</span></div>
    <div><b>99,2%</b><span>tepat waktu</span></div>
    <div><b>24/7</b><span>layanan pelanggan</span></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2>Layanan kami</h2>
    <p class="sub">Pilih moda yang sesuai kebutuhan dan anggaran Anda.</p>
    <div class="grid-3">
      <?php foreach ($services as $s): ?>
        <article class="card service">
          <div class="ico"><?= $s['icon'] ?></div>
          <h3><?= e($s['name']) ?></h3>
          <p><?= e($s['desc']) ?></p>
          <small>Estimasi <?= e($s['days']) ?> hari</small>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <h2>Cara kerja</h2>
    <ol class="steps">
      <li><b>Pesan</b><span>Hubungi kami atau isi form, kurir menjemput ke lokasi.</span></li>
      <li><b>Kemas</b><span>Barang ditimbang, dikemas aman, dan diberi nomor resi.</span></li>
      <li><b>Kirim</b><span>Dipantau di setiap hub sampai tujuan.</span></li>
      <li><b>Terima</b><span>Bukti serah terima digital dikirim ke Anda.</span></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap cta-band">
    <div><h2>Butuh kontrak pengiriman rutin?</h2><p>Dapatkan tarif korporat dan akun manajer khusus.</p></div>
    <a class="btn" href="kontak.php">Hubungi sales</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
