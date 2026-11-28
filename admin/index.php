<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/store.php';
require __DIR__ . '/../includes/ui.php';
admin_require();

$q = trim((string)($_GET['q'] ?? ''));
$rows = [];
$error = null;
try {
    $rows = shipment_list($q, 50);
} catch (Throwable $ex) {
    error_log('admin list: ' . $ex->getMessage());
    $error = 'Gagal memuat data resi. Periksa pengaturan database.';
}

$base = '/';
$noindex = true;
$pageTitle = 'Admin · Daftar Resi';
require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Daftar Resi</h1>
    <div class="toolbar">
      <form method="get">
        <input name="q" value="<?= e($q) ?>" placeholder="Cari STT / pengirim / penerima">
        <button class="btn btn-sm">Cari</button>
      </form>
      <div style="display:flex;gap:8px">
        <a class="btn btn-sm" href="/admin/shipment.php?new=1">+ Buat resi</a>
        <form method="post" action="/admin/logout.php">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <button class="btn btn-sm btn-ghost" style="color:var(--navy);border-color:var(--line)">Keluar</button>
        </form>
      </div>
    </div>

    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>

    <div class="table-wrap"><table>
      <thead><tr><th>STT</th><th>Layanan</th><th>Rute</th><th>Penerima</th><th>Status</th><th>Update terakhir</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $s): ?>
        <tr>
          <td><a href="/admin/shipment.php?stt=<?= e(rawurlencode($s['stt'])) ?>"><?= e($s['stt']) ?></a></td>
          <td><?= e(SERVICES[$s['service']] ?? $s['service']) ?></td>
          <td><?= e($s['origin']) ?> → <?= e($s['destination']) ?></td>
          <td><?= e($s['receiver']) ?></td>
          <td><?= status_badge($s) ?></td>
          <td><?= e($s['last_at'] !== '' ? tgl($s['last_at']) : '—') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows && !$error): ?>
        <tr><td colspan="6">Belum ada resi<?= $q !== '' ? ' yang cocok' : '' ?>. Klik “Buat resi” untuk memulai.</td></tr>
      <?php endif; ?>
      </tbody>
    </table></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
