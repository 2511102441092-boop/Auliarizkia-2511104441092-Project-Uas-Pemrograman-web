<?php
require_once '../config/koneksi.php';require_once '../config/functions.php';require_admin();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$nama=trim($_POST['nama_kategori']??'');$desc=trim($_POST['deskripsi']??'');
 if($nama==='')$error='Nama kategori wajib diisi.';else{try{$s=$pdo->prepare("INSERT INTO kategori(nama_kategori,deskripsi) VALUES(?,?)");$s->execute([$nama,$desc]);redirect('kategori.php?ok=1');}catch(PDOException $e){$error='Kategori sudah ada atau gagal disimpan.';}}}
if(isset($_GET['hapus'])){$id=(int)$_GET['hapus'];$s=$pdo->prepare("DELETE FROM kategori WHERE id=?");$s->execute([$id]);redirect('kategori.php');}
$items=$pdo->query("SELECT k.*,COUNT(l.id) jumlah FROM kategori k LEFT JOIN layanan l ON l.kategori_id=k.id GROUP BY k.id ORDER BY k.nama_kategori")->fetchAll();
$pageTitle='Kategori | Admin';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container"><h1 class="page-title">Kelola Kategori</h1><p><a href="dashboard.php">← Dashboard</a></p>
<div class="panel" style="margin-bottom:20px"><h2>Tambah Kategori</h2><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid"><div class="field"><label>Nama kategori</label><input name="nama_kategori" required></div><div class="field"><label>Deskripsi</label><input name="deskripsi"></div></div><button class="btn">Simpan</button></form></div>
<div class="panel table-wrap"><table><tr><th>Kategori</th><th>Jumlah layanan</th><th>Aksi</th></tr><?php foreach($items as $k): ?><tr><td><?= e($k['nama_kategori']) ?></td><td><?= (int)$k['jumlah'] ?></td><td><a class="btn btn-small btn-outline" href="kategori.php?hapus=<?= (int)$k['id'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a></td></tr><?php endforeach; ?></table></div>
</div></main><?php include '../includes/footer.php'; ?>
