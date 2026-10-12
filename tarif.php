<?php
require __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';
$zones = require __DIR__ . '/data/zones.php';
$pageTitle = 'Cek Tarif';

$result = null;
$error = null;
$in = ['from' => 'Jakarta', 'to' => 'Surabaya', 'service' => 'reguler', 'weight' => '1', 'l' => '', 'w' => '', 'h' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($in as $k => $_) {
        $in[$k] = trim((string)($_POST[$k] ?? ''));
    }
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi tidak valid, muat ulang halaman.';
    } elseif (!isset($zones[$in['from']], $zones[$in['to']]) || !isset($services[$in['service']]) || $services[$in['service']]['per_kg'] === 0) {
        $error = 'Pilihan kota atau layanan tidak valid.';
    } elseif (!is_numeric($in['weight']) || (float)$in['weight'] <= 0 || (float)$in['weight'] > 5000) {
        $error = 'Berat harus antara 0,1 dan 5000 kg.';
    } else {
        $actual = (float)$in['weight'];
        $vol = 0.0;
        if ($in['l'] !== '' && $in['w'] !== '' && $in['h'] !== '' && is_numeric($in['l']) && is_numeric($in['w']) && is_numeric($in['h'])) {
            $vol = ((float)$in['l'] * (float)$in['w'] * (float)$in['h']) / 6000; // rumus berat volumetrik
        }
        $chargeable = max(1, (int)ceil(max($actual, $vol)));
        $svc = $services[$in['service']];
        $zone = $in['from'] === $in['to'] ? 1.0 : max($zones[$in['from']], $zones[$in['to']]);
        $cost = (int)(round($svc['per_kg'] * $chargeable * $zone / 100) * 100);
        $result = ['kg' => $chargeable, 'cost' => $cost, 'svc' => $svc, 'vol' => $vol];
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow">
    <h1>Cek Tarif</h1>
    <p class="sub">Estimasi biaya kirim. Harga final dikonfirmasi saat penimbangan.</p>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <form class="card form" method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="row">
        <label>Asal<select name="from"><?php foreach (array_keys($zones) as $c): ?><option<?= $in['from'] === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></label>
        <label>Tujuan<select name="to"><?php foreach (array_keys($zones) as $c): ?><option<?= $in['to'] === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></label>
      </div>
      <label>Layanan<select name="service">
        <?php foreach ($services as $k => $s): if (!$s['per_kg']) continue; ?>
          <option value="<?= e($k) ?>"<?= $in['service'] === $k ? ' selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?></select></label>
      <label>Berat (kg)<input name="weight" type="number" step="0.1" min="0.1" value="<?= e($in['weight']) ?>" required></label>
      <div class="row3">
        <label>Panjang (cm)<input name="l" type="number" min="0" value="<?= e($in['l']) ?>"></label>
        <label>Lebar (cm)<input name="w" type="number" min="0" value="<?= e($in['w']) ?>"></label>
        <label>Tinggi (cm)<input name="h" type="number" min="0" value="<?= e($in['h']) ?>"></label>
      </div>
      <button class="btn block">Hitung tarif</button>
    </form>
    <?php if ($result): ?>
      <div class="card result">
        <small><?= e($result['svc']['name']) ?> · <?= e($in['from']) ?> → <?= e($in['to']) ?></small>
        <div class="price"><?= e(rupiah($result['cost'])) ?></div>
        <p>Berat tertagih <?= $result['kg'] ?> kg · estimasi <?= e($result['svc']['days']) ?> hari kerja</p>
        <a class="btn btn-sm" href="kontak.php">Pesan penjemputan</a>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
