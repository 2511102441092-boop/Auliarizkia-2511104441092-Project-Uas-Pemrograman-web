<?php
require_once '../config/koneksi.php';require_once '../config/functions.php';require_admin();
$id=(int)($_GET['id']??0);$s=$pdo->prepare("SELECT * FROM layanan WHERE id=?");$s->execute([$id]);$item=$s->fetch();if(!$item)exit('Layanan tidak ditemukan.');
$cats=$pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$nama=trim($_POST['nama_layanan']??'');$cat=(int)($_POST['kategori_id']??0);$harga=(int)($_POST['harga']??0);$desc=trim($_POST['deskripsi']??'');$aktif=isset($_POST['aktif'])?1:0;
 if($nama===''||$cat<1||$harga<0)$error='Periksa kembali data layanan.';
 else{try{$gambar=upload_image('gambar',$item['gambar']);$u=$pdo->prepare("UPDATE layanan SET kategori_id=?,nama_layanan=?,deskripsi=?,harga=?,gambar=?,aktif=? WHERE id=?");$u->execute([$cat,$nama,$desc,$harga,$gambar,$aktif,$id]);redirect('layanan.php?updated=1');}catch(Throwable $e){$error=$e->getMessage();}}}
$pageTitle='Edit Layanan';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container" style="max-width:760px"><div class="panel"><h1 class="page-title">Edit Layanan</h1><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Nama layanan</label><input name="nama_layanan" value="<?= e($item['nama_layanan']) ?>" required></div>
<div class="form-grid"><div class="field"><label>Kategori</label><select name="kategori_id" required><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $item['kategori_id']==$c['id']?'selected':'' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></div><div class="field"><label>Harga (Rp)</label><input type="number" name="harga" min="0" value="<?= (int)$item['harga'] ?>" required></div></div>
<div class="field"><label>Deskripsi</label><textarea name="deskripsi"><?= e($item['deskripsi']) ?></textarea></div>
<?php if($item['gambar']): ?><img src="../assets/uploads/<?= e($item['gambar']) ?>" width="120" alt="Foto saat ini"><?php endif; ?>
<div class="field"><label>Ganti foto (opsional)</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="field"><label><input type="checkbox" name="aktif" <?= $item['aktif']?'checked':'' ?>> Layanan aktif</label></div>
<button class="btn">Simpan Perubahan</button> <a class="btn btn-outline" href="layanan.php">Kembali</a></form></div></div></main>
<?php include '../includes/footer.php'; ?>
