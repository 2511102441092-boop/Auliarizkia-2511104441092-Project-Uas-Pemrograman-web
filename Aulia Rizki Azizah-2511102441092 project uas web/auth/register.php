<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
if (!empty($_SESSION['user'])) redirect('../index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Lengkapi nama, gunakan email valid, dan password minimal 8 karakter.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);
        if ($check->fetch()) $error = 'Email sudah terdaftar.';
        else {
            $stmt = $pdo->prepare("INSERT INTO users(nama,email,password,role) VALUES(?,?,?,'pelanggan')");
            $stmt->execute([$nama,$email,password_hash($password,PASSWORD_DEFAULT)]);
            redirect('login.php?registered=1');
        }
    }
}
$pageTitle='Daftar | BeautyCare'; $assetPrefix='../'; $homePrefix='../';
include '../includes/header.php';
?>
<main class="page"><div class="container auth-wrap"><div class="panel">
<h1 class="page-title">Buat Akun</h1><p class="muted">Daftar untuk mulai memesan layanan BeautyCare.</p>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Nama lengkap</label><input name="nama" required value="<?= e($_POST['nama']??'') ?>"></div>
<div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div>
<div class="field"><label>Password</label><input type="password" name="password" minlength="8" required></div>
<button class="btn" type="submit">Daftar Sekarang</button>
</form><p class="notice">Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
</div></div></main>
<?php include '../includes/footer.php'; ?>
