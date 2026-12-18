<?php
require_once '../config/koneksi.php';require_once '../config/functions.php';require_admin();
$cats=$pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$nama=trim($_POST['nama_layanan']??'');$cat=(int)($_POST['kategori_id']??0);$harga=(int)($_POST['harga']??0);$desc=trim($_POST['deskripsi']??'');
 if($nama===''||$cat<1||$harga<0)$error='Periksa kembali data layanan.';
 else{try{$gambar=upload_image('gambar');$s=$pdo->prepare("INSERT INTO layanan(kategori_id,nama_layanan,deskripsi,harga,gambar) VALUES(?,?,?,?,?)");$s->execute([$cat,$nama,$desc,$harga,$gambar]);redirect('layanan.php?saved=1');}catch(Throwable $e){$error=$e->getMessage();}}}
$pageTitle='Tambah Layanan';$assetPrefix=$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container" style="max-width:760px"><div class="panel"><h1 class="page-title">Tambah Layanan</h1><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Nama layanan</label><input name="nama_layanan" required></div>
<div class="form-grid"><div class="field"><label>Kategori</label><select name="kategori_id" required><option value="">Pilih kategori</option><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></div><div class="field"><label>Harga (Rp)</label><input type="number" name="harga" min="0" required></div></div>
<div class="field"><label>Deskripsi</label><textarea name="deskripsi"></textarea></div><div class="field"><label>Foto layanan (JPG/PNG/WEBP, maks. 2 MB)</label><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></div>
<button class="btn">Simpan</button> <a class="btn btn-outline" href="layanan.php">Kembali</a></form></div></div></main>
<?php include '../includes/footer.php'; ?>
