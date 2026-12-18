<?php
require_once '../config/koneksi.php';require_once '../config/functions.php';require_admin();
$total=$pdo->query("SELECT COUNT(*) FROM booking")->fetchColumn();
$pending=$pdo->query("SELECT COUNT(*) FROM booking WHERE status='Pending'")->fetchColumn();
$services=$pdo->query("SELECT COUNT(*) FROM layanan")->fetchColumn();
$latest=$pdo->query("SELECT b.*,u.nama,GROUP_CONCAT(l.nama_layanan SEPARATOR ', ') layanan FROM booking b JOIN users u ON u.id=b.user_id LEFT JOIN detail_booking d ON d.booking_id=b.id LEFT JOIN layanan l ON l.id=d.layanan_id GROUP BY b.id ORDER BY b.created_at DESC LIMIT 8")->fetchAll();
$pageTitle='Dashboard Admin | BeautyCare';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container"><h1 class="page-title">Dashboard Admin</h1><p class="muted">Selamat datang, <?= e($_SESSION['user']['nama']) ?>.</p>
<div class="stats"><div class="stat">Total Booking<strong><?= (int)$total ?></strong></div><div class="stat">Menunggu<strong><?= (int)$pending ?></strong></div><div class="stat">Total Layanan<strong><?= (int)$services ?></strong></div></div>
<div class="actions" style="margin:20px 0"><a class="btn" href="layanan.php">Kelola Layanan</a><a class="btn btn-outline" href="kategori.php">Kelola Kategori</a><a class="btn btn-outline" href="booking.php">Kelola Booking</a></div>
<div class="panel"><h2>Booking Terbaru</h2><div class="table-wrap"><table><tr><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Status</th></tr>
<?php foreach($latest as $b): ?><tr><td><?= e($b['nama']) ?></td><td><?= e($b['layanan']) ?></td><td><?= e($b['tanggal']) ?> <?= e(substr($b['jam'],0,5)) ?></td><td><span class="badge"><?= e($b['status']) ?></span></td></tr><?php endforeach; ?>
<?php if(!$latest): ?><tr><td colspan="4">Belum ada booking.</td></tr><?php endif; ?></table></div></div>
</div></main><?php include '../includes/footer.php'; ?>
