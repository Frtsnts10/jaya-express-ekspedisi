<?php
require_once __DIR__ . '/config.php';
$current = basename($_SERVER['SCRIPT_NAME']);
$pageTitle = isset($pageTitle) ? $pageTitle . ' · ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e(SITE_TAGLINE) ?>">
<link rel="icon" href="assets/img/logo.png" type="image/png">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body<?= isset($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="index.php"><img src="assets/img/logo.png" alt="<?= e(COMPANY) ?>" width="360" height="179"></a>
    <button class="burger" aria-label="Menu" aria-expanded="false" data-burger>☰</button>
    <nav class="nav" data-nav>
      <?php foreach (NAV as $file => $label): ?>
        <a href="<?= e($file) ?>"<?= $file === $current ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-sm" href="kontak.php">Hubungi Kami</a>
    </nav>
  </div>
</header>
<main>
