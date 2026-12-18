<?php
require_once 'config/koneksi.php';
require_once 'config/functions.php';
$pageTitle = 'BeautyCare Salon | Beranda';
$assetPrefix = $homePrefix = '';
$stmt = $pdo->query("SELECT l.*, k.nama_kategori FROM layanan l LEFT JOIN kategori k ON k.id=l.kategori_id WHERE l.aktif=1 ORDER BY l.id DESC LIMIT 3");
$layanan = $stmt->fetchAll();
include 'includes/header.php';
?>
<main>
<section class="hero"><div class="container hero-grid">
<div><span class="eyebrow">Beauty • Care • Confidence</span><h1>Rawat dirimu,<br>rayakan cantikmu.</h1>
<p>Manjakan diri dengan layanan perawatan pilihan dari BeautyCare Salon. Pilih layanan dan pesan jadwal dengan mudah secara online.</p>
<a class="btn" href="pages/layanan.php">Jelajahi Layanan</a>
<a class="btn btn-outline" href="pages/booking.php" style="margin-left:8px">Booking Sekarang</a></div>
<img class="hero-image" src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=900&q=85" alt="Interior salon cantik" onerror="this.src='https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=900&q=85'">
</div></section>
<section class="section"><div class="container">
<div class="section-head"><span class="eyebrow">Pilihan untukmu</span><h2>Layanan Favorit</h2><p>Perawatan pilihan untuk menemani penampilan terbaikmu.</p></div>
<div class="cards">
<?php foreach ($layanan as $item): ?>
<article class="card">
<img src="<?= $item['gambar'] ? 'assets/uploads/'.e($item['gambar']) : 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80' ?>" alt="<?= e($item['nama_layanan']) ?>">
<div class="card-body"><h3><?= e($item['nama_layanan']) ?></h3><p class="muted"><?= e($item['nama_kategori'] ?? 'Perawatan') ?></p><div class="price">Rp <?= number_format($item['harga'],0,',','.') ?></div></div>
</article>
<?php endforeach; ?>
<?php if (!$layanan): ?><p class="empty">Layanan akan segera tersedia.</p><?php endif; ?>
</div><div style="text-align:center;margin-top:28px"><a class="btn btn-outline" href="pages/layanan.php">Lihat Semua Layanan</a></div>
</div></section>
</main>
<?php include 'includes/footer.php'; ?>
