<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid($_POST['csrf'] ?? null)) {
    admin_logout();
    header('Location: /admin/login.php');
    exit;
}
header('Location: /admin/index.php');
