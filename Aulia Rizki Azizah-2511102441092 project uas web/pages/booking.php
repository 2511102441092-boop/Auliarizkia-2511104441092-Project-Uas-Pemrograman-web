<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_login();

$error = '';

$services = $pdo->query("
    SELECT id, nama_layanan, harga
    FROM layanan
    WHERE aktif = 1
    ORDER BY nama_layanan
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $layananId = (int)($_POST['layanan_id'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? '';
    $jam = $_POST['jam'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    $valid = $pdo->prepare("
        SELECT id, harga
        FROM layanan
        WHERE id = ? AND aktif = 1
    ");
    $valid->execute([$layananId]);
    $service = $valid->fetch();

    $dateValid = $tanggal && $tanggal >= date('Y-m-d');

    if (
        $nama_pelanggan === '' ||
        mb_strlen($nama_pelanggan) > 100 ||
        !$service ||
        !$dateValid ||
        !preg_match('/^(09|1[0-7]):(00|30)$/', $jam)
    ) {
        $error = 'Mohon lengkapi nama pelanggan, layanan, tanggal, dan jam booking.';
    } else {
        $foto = upload_image('foto_referensi');

        $stmt = $pdo->prepare("
            INSERT INTO booking
            (user_id, nama_pelanggan, tanggal, jam, status,
             total_harga, catatan, foto_referensi)
            VALUES (?, ?, ?, ?, 'Pending', ?, ?, ?)
        ");

        $stmt->execute([
            $_SESSION['user']['id'],
            $nama_pelanggan,
            $tanggal,
            $jam,
            $service['harga'],
            $catatan,
            $foto
        ]);

        $bookingId = (int)$pdo->lastInsertId();

        $detail = $pdo->prepare("
            INSERT INTO detail_booking
            (booking_id, layanan_id, harga)
            VALUES (?, ?, ?)
        ");

        $detail->execute([
            $bookingId,
            $layananId,
            $service['harga']
        ]);

        redirect('riwayat.php?created=1');
    }
}

$selected = (int)($_GET['layanan'] ?? 0);

$pageTitle = 'Booking | BeautyCare';
$assetPrefix = $homePrefix = '../';
include '../includes/header.php';
?>

<main class="page">
<div class="container" style="max-width:760px">
<div class="panel">

<span class="eyebrow">Appointment</span>
<h1 class="page-title">Booking Jadwal</h1>

<p class="muted">
Isi formulir berikut untuk memesan layanan salon.
</p>

<?php if ($error): ?>
<div class="alert"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

<div class="field">
<label>Nama Pelanggan</label>
<input
type="text"
name="nama_pelanggan"
placeholder="Masukkan nama lengkap"
maxlength="100"
value="<?= e($_POST['nama_pelanggan'] ?? '') ?>"
required>
</div>

<div class="field">
<label>Pilih layanan</label>
<select name="layanan_id" required>
<option value="">-- Pilih layanan --</option>

<?php foreach ($services as $s): ?>
<option
value="<?= (int)$s['id'] ?>"
<?= $selected === (int)$s['id'] ? 'selected' : '' ?>>
<?= e($s['nama_layanan']) ?> —
Rp <?= number_format($s['harga'], 0, ',', '.') ?>
</option>
<?php endforeach; ?>

</select>
</div>

<div class="form-grid">

<div class="field">
<label>Tanggal booking</label>
<input
type="date"
name="tanggal"
min="<?= date('Y-m-d') ?>"
value="<?= e($_POST['tanggal'] ?? '') ?>"
required>
</div>

<div class="field">
<label>Jam booking</label>
<select name="jam" required>
<option value="">-- Pilih jam --</option>

<?php for ($h = 9; $h <= 17; $h++): ?>
<?php foreach (['00', '30'] as $m): ?>
<?php $time = sprintf('%02d:%s', $h, $m); ?>
<option
value="<?= $time ?>"
<?= ($_POST['jam'] ?? '') === $time ? 'selected' : '' ?>>
<?= $time ?>
</option>
<?php endforeach; ?>
<?php endfor; ?>

</select>
</div>

</div>

<div class="field">
<label>Catatan (opsional)</label>
<textarea
name="catatan"
placeholder="Tuliskan permintaan khusus jika ada..."><?= e($_POST['catatan'] ?? '') ?></textarea>
</div>

<div class="field">
<label>Foto referensi (opsional, JPG/PNG/WEBP, maks. 2 MB)</label>
<input
type="file"
name="foto_referensi"
accept=".jpg,.jpeg,.png,.webp">
</div>

<p class="notice">
Jam operasional: 09.00–18.00 WITA.
Pemesanan akan berstatus Pending sampai dikonfirmasi admin.
</p>

<button class="btn" type="submit">
Kirim Booking
</button>

</form>
</div>
</div>
</main>

<?php include '../includes/footer.php'; ?>