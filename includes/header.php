<?php
require_once __DIR__ . '/config.php';
$base = $base ?? '';
$current = str_contains($_SERVER['SCRIPT_NAME'], '/admin/') ? '' : basename($_SERVER['SCRIPT_NAME']);
$pageTitle = isset($pageTitle) ? $pageTitle . ' · ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e(SITE_TAGLINE) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="icon" href="<?= e($base) ?>assets/img/logo.png" type="image/png">
<link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
</head>
<body<?= isset($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="<?= e($base) ?>index.php"><img src="<?= e($base) ?>assets/img/logo.png" alt="<?= e(COMPANY) ?>" width="360" height="179"></a>
    <button class="burger" aria-label="Menu" aria-expanded="false" data-burger>☰</button>
    <nav class="nav" data-nav>
      <?php foreach (NAV as $file => $label): ?>
        <a href="<?= e($base . $file) ?>"<?= $file === $current ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-sm" href="<?= e($base) ?>kontak.php">Hubungi Kami</a>
    </nav>
  </div>
</header>
<main>
