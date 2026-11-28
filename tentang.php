<?php
require __DIR__ . '/includes/config.php';
$bodyClass = 'fit';
$pageTitle = 'Tentang Kami';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow prose">
    <h1>Tentang Kami</h1>
    <p><b><?= e(COMPANY) ?></b> berdiri pada tanggal 2 Februari <?= FOUNDED ?>, merupakan perusahaan yang bergerak di bidang jasa pengiriman via udara. Berkantor pusat di <?= e(SITE_ADDRESS) ?>. Kami hadir untuk memberikan pelayanan serta kemudahan bagi para pelanggan dalam hal jasa pengiriman barang.</p>
    <p>Kami didukung oleh tenaga profesional yang handal untuk masing-masing bidang. Selain itu, demi memperluas jangkauan, kami telah menjalin kerja sama dengan beberapa agen serta pengantaran (delivery) di sejumlah daerah, kota, kabupaten di Indonesia untuk mendukung kecepatan serta ketepatan waktu penyampaian, dengan harga kompetitif yang kami tawarkan kepada pelanggan.</p>
    <p><b>Agen kargo dari:</b></p>
    <ul class="partners"><li>Garuda Indonesia</li><li>Lion Air</li><li>Citilink</li><li>Sriwijaya Air</li></ul>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
