<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/store.php';
require __DIR__ . '/../includes/ui.php';
admin_require();

function field(string $k): string
{
    return trim((string)($_POST[$k] ?? ''));
}

function len_ok(string $v, int $min, int $max): bool
{
    $n = mb_strlen($v);
    return $n >= $min && $n <= $max;
}

function parse_wib(string $v): ?string
{
    try {
        return $v === '' ? date('c') : (new DateTimeImmutable($v, new DateTimeZone('Asia/Jakarta')))->format('c');
    } catch (Throwable $e) {
        return null;
    }
}

$stt = strtoupper(trim((string)($_GET['stt'] ?? '')));
$isNew = isset($_GET['new']);
$errors = [];
$form = ['stt' => '', 'service' => 'udara', 'origin' => '', 'destination' => '', 'sender' => '', 'receiver' => '', 'weight' => ''];
$ev = ['status' => 'Transit', 'location' => '', 'note' => '', 'at' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = field('action');
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors[] = 'Sesi tidak valid, muat ulang halaman.';
    } elseif ($action === 'create') {
        $isNew = true;
        foreach (['stt', 'service', 'origin', 'destination', 'sender', 'receiver', 'weight'] as $k) {
            $form[$k] = field($k);
        }
        $newStt = strtoupper($form['stt']);
        if ($newStt !== '' && !preg_match(STT_PATTERN, $newStt)) $errors[] = 'Nomor STT 4–30 karakter: huruf, angka, - atau /.';
        if (!isset(SERVICES[$form['service']])) $errors[] = 'Layanan tidak valid.';
        if (!len_ok($form['origin'], 2, 80)) $errors[] = 'Kota asal wajib diisi (2–80 karakter).';
        if (!len_ok($form['destination'], 2, 80)) $errors[] = 'Kota tujuan wajib diisi (2–80 karakter).';
        if (!len_ok($form['receiver'], 2, 120)) $errors[] = 'Nama penerima wajib diisi (2–120 karakter).';
        if (!len_ok($form['sender'], 0, 120)) $errors[] = 'Nama pengirim maksimal 120 karakter.';
        if ($form['weight'] !== '' && (!is_numeric($form['weight']) || (float)$form['weight'] < 0 || (float)$form['weight'] > 100000)) $errors[] = 'Berat tidak valid.';
        if (!$errors) {
            $newStt = $newStt !== '' ? $newStt : stt_generate();
            try {
                shipment_create([
                    'stt' => $newStt, 'service' => $form['service'], 'origin' => $form['origin'], 'destination' => $form['destination'],
                    'sender' => $form['sender'], 'receiver' => $form['receiver'],
                    'weight_kg' => $form['weight'] === '' ? null : (float)$form['weight'],
                ]);
                try {
                    event_add($newStt, 'Diterima', $form['origin'], '', date('c'));
                } catch (Throwable $ex) {
                    error_log('admin first event: ' . $ex->getMessage());
                }
                header('Location: /admin/shipment.php?stt=' . rawurlencode($newStt) . '&ok=created');
                exit;
            } catch (Throwable $ex) {
                $errors[] = $ex->getCode() === 409 ? 'Nomor STT sudah dipakai.' : 'Gagal menyimpan resi. Periksa pengaturan database.';
                if ($ex->getCode() !== 409) error_log('admin create: ' . $ex->getMessage());
            }
        }
    } elseif ($action === 'event') {
        $stt = strtoupper(field('stt'));
        foreach (['status', 'location', 'note', 'at'] as $k) {
            $ev[$k] = field($k);
        }
        $at = parse_wib($ev['at']);
        if (!preg_match(STT_PATTERN, $stt)) $errors[] = 'STT tidak valid.';
        if (!in_array($ev['status'], STATUSES, true)) $errors[] = 'Status tidak valid.';
        if (!len_ok($ev['location'], 2, 80)) $errors[] = 'Lokasi wajib diisi (2–80 karakter).';
        if (!len_ok($ev['note'], 0, 200)) $errors[] = 'Catatan maksimal 200 karakter.';
        if ($at === null) $errors[] = 'Waktu tidak valid.';
        if (!$errors) {
            try {
                event_add($stt, $ev['status'], $ev['location'], $ev['note'], $at);
                header('Location: /admin/shipment.php?stt=' . rawurlencode($stt) . '&ok=event');
                exit;
            } catch (Throwable $ex) {
                $errors[] = in_array($ex->getCode(), [404, 409], true) ? 'STT tidak ditemukan.' : 'Gagal menyimpan status. Periksa pengaturan database.';
                error_log('admin event: ' . $ex->getMessage());
            }
        }
    }
}

$shipment = null;
if (!$isNew && $stt !== '' && preg_match(STT_PATTERN, $stt)) {
    try {
        $shipment = shipment_find($stt);
    } catch (Throwable $ex) {
        error_log('admin find: ' . $ex->getMessage());
        $errors[] = 'Gagal memuat resi. Periksa pengaturan database.';
    }
}
if (!$isNew && !$shipment && !$errors) {
    $errors[] = $stt === '' ? 'Pilih resi dari daftar.' : 'Resi tidak ditemukan.';
}

$ok = $_GET['ok'] ?? '';
$base = '/';
$noindex = true;
$pageTitle = $isNew ? 'Admin · Resi Baru' : 'Admin · ' . $stt;
require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <div class="toolbar"><a href="/admin/index.php">← Daftar resi</a></div>
    <?php if ($ok === 'created'): ?><div class="alert okay">Resi dibuat dengan status awal “Diterima”.</div><?php endif; ?>
    <?php if ($ok === 'event'): ?><div class="alert okay">Status ditambahkan.</div><?php endif; ?>
    <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>

    <?php if ($isNew): ?>
      <h1>Buat resi baru</h1>
      <form class="card form narrow" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <label>Nomor STT <small>(kosongkan untuk dibuat otomatis)</small><input name="stt" value="<?= e($form['stt']) ?>" placeholder="mis. JEX2K5M7QRP"></label>
        <label>Layanan<select name="service"><?php foreach (SERVICES as $k => $v): ?><option value="<?= e($k) ?>"<?= $form['service'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></label>
        <div class="row">
          <label>Kota asal<input name="origin" value="<?= e($form['origin']) ?>" required></label>
          <label>Kota tujuan<input name="destination" value="<?= e($form['destination']) ?>" required></label>
        </div>
        <div class="row">
          <label>Pengirim<input name="sender" value="<?= e($form['sender']) ?>"></label>
          <label>Penerima<input name="receiver" value="<?= e($form['receiver']) ?>" required></label>
        </div>
        <label>Berat (kg) <small>(opsional)</small><input name="weight" type="number" step="0.01" min="0" value="<?= e($form['weight']) ?>"></label>
        <button class="btn block">Simpan resi</button>
      </form>
    <?php elseif ($shipment): ?>
      <div class="admin-grid">
        <div class="card">
          <div class="track-head">
            <div><small>STT / Resi</small><h3><?= e($shipment['stt']) ?></h3></div>
            <?= status_badge($shipment) ?>
          </div>
          <dl class="meta">
            <div><dt>Layanan</dt><dd><?= e(SERVICES[$shipment['service']] ?? $shipment['service']) ?></dd></div>
            <div><dt>Rute</dt><dd><?= e($shipment['origin']) ?> → <?= e($shipment['destination']) ?></dd></div>
            <div><dt>Pengirim</dt><dd><?= e($shipment['sender'] ?: '—') ?></dd></div>
            <div><dt>Penerima</dt><dd><?= e($shipment['receiver']) ?></dd></div>
            <?php if ($shipment['weight_kg'] !== null): ?><div><dt>Berat</dt><dd><?= e((string)$shipment['weight_kg']) ?> kg</dd></div><?php endif; ?>
          </dl>
          <?php render_timeline($shipment['events']); ?>
          <div class="toolbar" style="margin:8px 0 0;justify-content:flex-start">
            <a class="btn btn-sm" href="/admin/print.php?stt=<?= e(rawurlencode($shipment['stt'])) ?>" target="_blank" rel="noopener">🖨 Cetak STT + QR</a>
            <a href="/lacak.php?resi=<?= e(rawurlencode($shipment['stt'])) ?>" target="_blank" rel="noopener">Lihat halaman publik ↗</a>
          </div>
        </div>
        <form class="card form" method="post">
          <h3 style="margin-top:0">Tambah status</h3>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="event">
          <input type="hidden" name="stt" value="<?= e($shipment['stt']) ?>">
          <label>Status<select name="status"><?php foreach (STATUSES as $st): ?><option<?= $ev['status'] === $st ? ' selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?></select></label>
          <label>Lokasi<input name="location" value="<?= e($ev['location']) ?>" placeholder="mis. Hub Cengkareng" required></label>
          <label>Catatan <small>(opsional)</small><input name="note" value="<?= e($ev['note']) ?>"></label>
          <label>Waktu <small>(WIB, kosong = sekarang)</small><input name="at" type="datetime-local" value="<?= e($ev['at']) ?>"></label>
          <button class="btn block">Simpan status</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
