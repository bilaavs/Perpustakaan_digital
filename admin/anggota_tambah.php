<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$error='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $u=$_POST['username'];
    if (mysqli_num_rows(query("SELECT * FROM anggota WHERE username='$u'"))>0) { $error="Username sudah digunakan!"; }
    else {
        query("INSERT INTO anggota (nama,kelas,no_telp,username,password) VALUES ('{$_POST['nama']}','{$_POST['kelas']}','{$_POST['no_telp']}','$u','".md5($_POST['password'])."')");
        $_SESSION['success']="Anggota berhasil ditambahkan!";
        header("Location: anggota.php"); exit();
    }
}
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Tambah Anggota</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>+ Tambah Anggota</h1><a href="anggota.php" class="btn btn-secondary btn-sm">← Kembali</a></div>
    <div class="card" style="max-width:480px;">
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required></div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telp" class="form-control" placeholder="Opsional"></div>
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" placeholder="Username unik" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" placeholder="Password" required></div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-navy btn-sm" style="padding:8px 20px;">Simpan</button>
                <a href="anggota.php" class="btn btn-secondary btn-sm" style="padding:8px 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>
</body></html>
