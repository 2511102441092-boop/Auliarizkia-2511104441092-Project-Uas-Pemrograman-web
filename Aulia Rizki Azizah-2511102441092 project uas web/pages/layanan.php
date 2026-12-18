<?php
require_once '../config/koneksi.php'; require_once '../config/functions.php';
$q=trim($_GET['q']??'');
$sql="SELECT l.*,k.nama_kategori FROM layanan l LEFT JOIN kategori k ON k.id=l.kategori_id WHERE l.aktif=1";
$params=[];
if($q!==''){ $sql.=" AND (l.nama_layanan LIKE ? OR k.nama_kategori LIKE ?)"; $params=["%$q%","%$q%"]; }
$sql.=" ORDER BY l.nama_layanan";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$items=$stmt->fetchAll();
$pageTitle='Layanan | BeautyCare';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container">
<div class="section-head"><span class="eyebrow">BeautyCare Menu</span><h1 class="page-title">Layanan Kami</h1><p>Pilih perawatan yang sesuai dengan kebutuhanmu.</p></div>
<form class="inline-form" method="get"><input class="search-input" name="q" placeholder="Cari nama layanan atau kategori..." value="<?= e($q) ?>"><button class="btn" type="submit">Cari</button><a class="btn btn-outline" href="layanan.php">Reset</a></form>
<div class="cards">
<?php foreach($items as $item): ?><article class="card">
<img src="<?= $item['gambar']?'../assets/uploads/'.e($item['gambar']):'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80' ?>" alt="<?= e($item['nama_layanan']) ?>">
<div class="card-body"><span class="badge"><?= e($item['nama_kategori']??'Umum') ?></span><h3><?= e($item['nama_layanan']) ?></h3><p class="muted"><?= e($item['deskripsi']) ?></p><p class="price">Rp <?= number_format($item['harga'],0,',','.') ?></p><a class="btn btn-small" href="booking.php?layanan=<?= (int)$item['id'] ?>">Booking</a></div>
</article><?php endforeach; ?>
</div><?php if(!$items): ?><div class="panel empty">Layanan tidak ditemukan.</div><?php endif; ?>
</div></main>
<?php include '../includes/footer.php'; ?>
