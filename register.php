<?php
require_once 'config/database.php';
$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $nama=$_POST['nama']; $kelas=$_POST['kelas']; $no_telp=$_POST['no_telp'];
    $username=$_POST['username']; $password=md5($_POST['password']); $confirm=$_POST['confirm_password'];
    if ($_POST['password']!=$confirm) { $error="Password tidak sama!"; }
    else {
        $cek=query("SELECT * FROM anggota WHERE username='$username'");
        if (mysqli_num_rows($cek)>0) { $error="Username sudah digunakan!"; }
        else {
            if (query("INSERT INTO anggota (nama,kelas,no_telp,username,password) VALUES ('$nama','$kelas','$no_telp','$username','$password')"))
                $success="Pendaftaran berhasil!";
            else $error="Pendaftaran gagal!";
        }
    }
}
?>
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-bg">
    <div class="auth-card" style="max-width:440px;">
        <div class="auth-logo">
            <div class="icon-circle">📖</div>
            <h1>Daftar Anggota</h1>
            <p>Buat akun perpustakaan baru</p>
        </div>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <a href="index.php" class="btn btn-navy btn-block">Pergi ke Login</a>
        <?php else: ?>
        <form method="POST">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required></div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telp" class="form-control" placeholder="Opsional"></div>
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" placeholder="Pilih username" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required></div>
            <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required></div>
            <button type="submit" class="btn btn-navy btn-block">Daftar</button>
        </form>
        <p class="auth-footer">Sudah punya akun? <a href="index.php" class="link-amber">Login</a></p>
        <?php endif; ?>
    </div>
</div>
</body></html>
