<?php
require_once __DIR__ . '/../config/functions.php';
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'BeautyCare Salon') ?></title>
<link rel="stylesheet" href="<?= e($assetPrefix ?? '') ?>assets/css/style.css">
</head>
<body>
<header class="site-header"><div class="container nav">
<a class="brand" href="<?= e($homePrefix ?? '') ?>index.php">BeautyCare<span style="color:#493b3e">.</span></a>
<nav class="nav-links">
<a href="<?= e($homePrefix ?? '') ?>index.php">Beranda</a>
<a href="<?= e($homePrefix ?? '') ?>pages/layanan.php">Layanan</a>
<?php if ($user): ?>
<a href="<?= e($homePrefix ?? '') ?>pages/booking.php">Booking</a>
<a href="<?= e($homePrefix ?? '') ?>pages/riwayat.php">Riwayat</a>
<?php if ($user['role'] === 'admin'): ?><a href="<?= e($homePrefix ?? '') ?>admin/dashboard.php">Admin</a><?php endif; ?>
<a href="<?= e($homePrefix ?? '') ?>auth/logout.php">Keluar</a>
<?php else: ?>
<a href="<?= e($homePrefix ?? '') ?>auth/login.php">Login</a>
<a class="btn btn-small" href="<?= e($homePrefix ?? '') ?>auth/register.php">Daftar</a>
<?php endif; ?>
</nav></div></header>
