<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();

// Mengambil riwayat booking milik pelanggan yang sedang login
$stmt = $pdo->prepare("
    SELECT
        b.*,
        b.nama_pelanggan,
        GROUP_CONCAT(l.nama_layanan SEPARATOR ', ') AS layanan
    FROM booking b
    LEFT JOIN detail_booking d ON d.booking_id = b.id
    LEFT JOIN layanan l ON l.id = d.layanan_id
    WHERE b.user_id = ?
    GROUP BY b.id
    ORDER BY b.created_at DESC
");

$stmt->execute([$_SESSION['user']['id']]);
$items = $stmt->fetchAll();

$pageTitle = 'Riwayat Booking | BeautyCare';
$assetPrefix = $homePrefix = '../';

include '../includes/header.php';
?>

<main class="page">
<div class="container">

<h1 class="page-title">Riwayat Booking</h1>

<p class="muted">
Lihat daftar pemesanan dan status layanan BeautyCare Salon kamu.
</p>

<?php if (isset($_GET['created'])): ?>
<div class="alert success">
Booking berhasil dikirim. Tunggu konfirmasi admin.
</div>
<?php endif; ?>

<div class="panel table-wrap">

<table>
<thead>
<tr>
<th>No.</th>
<th>Nama Pelanggan</th>
<th>Layanan</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Total Harga</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php foreach ($items as $i => $b): ?>

<tr>

<td><?= $i + 1 ?></td>

<td><?= e($b['nama_pelanggan']) ?></td>

<td><?= e($b['layanan'] ?? '-') ?></td>

<td><?= e($b['tanggal']) ?></td>

<td><?= e(substr($b['jam'], 0, 5)) ?></td>

<td>
Rp <?= number_format($b['total_harga'], 0, ',', '.') ?>
</td>

<td>
<span class="badge">
<?= e($b['status']) ?>
</span>
</td>

</tr>

<?php endforeach; ?>

<?php if (!$items): ?>

<tr>
<td colspan="7" class="empty">
Belum ada booking. Silakan pesan layanan terlebih dahulu.
</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>

<div style="margin-top:25px">
<a href="booking.php" class="btn">
Booking Layanan Sekarang
</a>
</div>

</div>
</main>

<?php include '../includes/footer.php'; ?>