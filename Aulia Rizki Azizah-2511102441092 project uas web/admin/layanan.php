<?php
require_once '../config/koneksi.php';require_once '../config/functions.php';require_admin();
if(isset($_GET['hapus'])){$id=(int)$_GET['hapus'];$s=$pdo->prepare("DELETE FROM layanan WHERE id=?");$s->execute([$id]);redirect('layanan.php?deleted=1');}
$q=trim($_GET['q']??'');$sql="SELECT l.*,k.nama_kategori FROM layanan l LEFT JOIN kategori k ON k.id=l.kategori_id";$params=[];
if($q!==''){$sql.=" WHERE l.nama_layanan LIKE ? OR k.nama_kategori LIKE ?";$params=["%$q%","%$q%"];}
$sql.=" ORDER BY l.id DESC";$s=$pdo->prepare($sql);$s->execute($params);$items=$s->fetchAll();
$pageTitle='Kelola Layanan | Admin';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container"><h1 class="page-title">Kelola Layanan</h1><p><a href="dashboard.php">← Dashboard</a></p>
<div class="actions" style="margin:18px 0"><a class="btn" href="tambah_layanan.php">+ Tambah Layanan</a></div>
<form class="inline-form"><input class="search-input" name="q" value="<?= e($q) ?>" placeholder="Cari layanan atau kategori"><button class="btn">Cari</button></form>
<div class="panel table-wrap"><table><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
<?php foreach($items as $l): ?><tr><td><?php if($l['gambar']): ?><img src="../assets/uploads/<?= e($l['gambar']) ?>" width="65" alt="Foto layanan"><?php else: ?>- <?php endif; ?></td><td><?= e($l['nama_layanan']) ?></td><td><?= e($l['nama_kategori']) ?></td><td>Rp <?= number_format($l['harga'],0,',','.') ?></td><td><?= $l['aktif']?'Aktif':'Nonaktif' ?></td><td class="actions"><a class="btn btn-small" href="edit_layanan.php?id=<?= (int)$l['id'] ?>">Edit</a><a class="btn btn-small btn-outline" href="layanan.php?hapus=<?= (int)$l['id'] ?>" onclick="return confirm('Hapus layanan ini?')">Hapus</a></td></tr><?php endforeach; ?>
<?php if(!$items): ?><tr><td colspan="6">Belum ada layanan.</td></tr><?php endif; ?></table></div></div></main>
<?php include '../includes/footer.php'; ?>
