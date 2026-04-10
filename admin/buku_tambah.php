<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
if ($_SERVER['REQUEST_METHOD']=='POST') {
    query("INSERT INTO buku (judul,penulis,penerbit,tahun,stok) VALUES ('{$_POST['judul']}','{$_POST['penulis']}','{$_POST['penerbit']}',{$_POST['tahun']},{$_POST['stok']})");
    $_SESSION['success']="Buku berhasil ditambahkan!";
    header("Location: buku.php"); exit();
}
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Tambah Buku</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>+ Tambah Buku</h1><a href="buku.php" class="btn btn-secondary btn-sm">← Kembali</a></div>
    <div class="card" style="max-width:520px;">
        <form method="POST">
            <div class="form-group"><label>Judul</label><input type="text" name="judul" class="form-control" placeholder="Judul buku" required></div>
            <div class="form-group"><label>Penulis</label><input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" required></div>
            <div class="form-group"><label>Tahun</label><input type="number" name="tahun" class="form-control" placeholder="Tahun terbit" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" value="1" min="0" required></div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-navy btn-sm" style="padding:8px 20px;">Simpan</button>
                <a href="buku.php" class="btn btn-secondary btn-sm" style="padding:8px 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>
</body></html>
