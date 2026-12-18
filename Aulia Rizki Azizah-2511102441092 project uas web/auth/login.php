<?php
require_once '../config/koneksi.php';
require_once '../config/functions.php';
if (!empty($_SESSION['user'])) redirect('../index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $stmt=$pdo->prepare("SELECT id,nama,email,password,role FROM users WHERE email=?");
 $stmt->execute([$email]); $user=$stmt->fetch();
 if($user && password_verify($password,$user['password'])){
   session_regenerate_id(true); unset($user['password']); $_SESSION['user']=$user;
   redirect($user['role']==='admin'?'../admin/dashboard.php':'../index.php');
 } else $error='Email atau password tidak sesuai.';
}
$pageTitle='Login | BeautyCare';$assetPrefix='../';$homePrefix='../';include '../includes/header.php';
?>
<main class="page"><div class="container auth-wrap"><div class="panel">
<h1 class="page-title">Selamat Datang</h1><p class="muted">Masuk ke akun BeautyCare kamu.</p>
<?php if(isset($_GET['registered'])): ?><div class="alert success">Pendaftaran berhasil. Silakan login.</div><?php endif; ?>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Email</label><input type="email" name="email" required></div>
<div class="field"><label>Password</label><input type="password" name="password" required></div>
<button class="btn" type="submit">Login</button></form>
<p class="notice">Belum punya akun? <a href="register.php">Daftar sekarang</a>.</p>
</div></div></main>
<?php include '../includes/footer.php'; ?>
