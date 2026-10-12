<?php
require __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';
$pageTitle = 'Layanan';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Layanan</h1>
    <p class="sub">Semua moda pengiriman dalam satu penyedia.</p>
    <div class="table-wrap"><table>
      <thead><tr><th>Layanan</th><th>Deskripsi</th><th>Mulai dari / kg</th><th>Estimasi</th></tr></thead>
      <tbody>
      <?php foreach ($services as $s): ?>
        <tr><td><?= $s['icon'] ?> <b><?= e($s['name']) ?></b></td><td><?= e($s['desc']) ?></td>
            <td><?= $s['per_kg'] ? e(rupiah($s['per_kg'])) : 'Hubungi kami' ?></td><td><?= e($s['days']) ?> hari</td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
