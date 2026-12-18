<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
require_admin();

$allowed = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (in_array($status, $allowed, true)) {
        $s = $pdo->prepare("UPDATE booking SET status=? WHERE id=?");
        $s->execute([$status, $id]);
        redirect('booking.php?updated=1');
    } else {
        $error = 'Status tidak valid.';
    }
}

$q = trim($_GET['q'] ?? '');

$sql = "
SELECT
    b.*,
    b.nama_pelanggan AS nama,
    u.email,
    GROUP_CONCAT(l.nama_layanan SEPARATOR ', ') AS layanan
FROM booking b
JOIN users u ON u.id = b.user_id
LEFT JOIN detail_booking d ON d.booking_id = b.id
LEFT JOIN layanan l ON l.id = d.layanan_id
";

$params = [];

if ($q !== '') {
    $sql .= "
    WHERE b.nama_pelanggan LIKE ?
    OR u.email LIKE ?
    OR b.status LIKE ?
    ";

    $params = [
        "%$q%",
        "%$q%",
        "%$q%"
    ];
}

$sql .= " GROUP BY b.id ORDER BY b.created_at DESC";

$s = $pdo->prepare($sql);
$s->execute($params);
$items = $s->fetchAll();

$pageTitle = 'Kelola Booking';
$assetPrefix = $homePrefix = '../';
include '../includes/header.php';
?>

<main class="page">
<div class="container">

<h1 class="page-title">Kelola Booking</h1>

<p><a href="dashboard.php">← Dashboard</a></p>

<form class="inline-form">
<input
class="search-input"
name="q"
value="<?= e($q) ?>"
placeholder="Cari nama pelanggan, email, status">

<button class="btn">Cari</button>
</form>

<?php if ($error): ?>
<div class="alert"><?= e($error) ?></div>
<?php endif; ?>

<div class="panel table-wrap">

<table>
<tr>
<th>Nama Pelanggan</th>
<th>Email</th>
<th>Layanan</th>
<th>Jadwal</th>
<th>Total</th>
<th>Status</th>
<th>Ubah Status</th>
</tr>

<?php foreach ($items as $b): ?>
<tr>

<td><?= e($b['nama_pelanggan']) ?></td>

<td><?= e($b['email']) ?></td>

<td><?= e($b['layanan'] ?? '') ?></td>

<td>
<?= e($b['tanggal']) ?><br>
<?= e(substr($b['jam'], 0, 5)) ?>
</td>

<td>
Rp <?= number_format($b['total_harga'], 0, ',', '.') ?>
</td>

<td>
<span class="badge"><?= e($b['status']) ?></span>
</td>

<td>
<form method="post" class="actions">

<input
type="hidden"
name="csrf_token"
value="<?= e(csrf_token()) ?>">

<input
type="hidden"
name="id"
value="<?= (int)$b['id'] ?>">

<select name="status">
<?php foreach ($allowed as $st): ?>
<option <?= $b['status'] === $st ? 'selected' : '' ?>>
<?= e($st) ?>
</option>
<?php endforeach; ?>
</select>

<button class="btn btn-small">Simpan</button>

</form>
</td>

</tr>
<?php endforeach; ?>

<?php if (!$items): ?>
<tr>
<td colspan="7">Belum ada data booking.</td>
</tr>
<?php endif; ?>

</table>
</div>
</div>
</main>

<?php include '../includes/footer.php'; ?>