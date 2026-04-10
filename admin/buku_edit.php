<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$id=(int)$_GET['id'];
$buku=fetch_one(query("SELECT * FROM buku WHERE id_buku=$id"));
if (!$buku) { header("Location: buku.php"); exit(); }
if ($_SERVER['REQUEST_METHOD']=='POST') {
    query("UPDATE buku SET judul='{$_POST['judul']}',penulis='{$_POST['penulis']}',penerbit='{$_POST['penerbit']}',tahun={$_POST['tahun']},stok={$_POST['stok']} WHERE id_buku=$id");
    $_SESSION['success']="Buku berhasil diperbarui!";
    header("Location: buku.php"); exit();
}
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Edit Buku</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>✏️ Edit Buku</h1><a href="buku.php" class="btn btn-secondary btn-sm">← Kembali</a></div>
    <div class="card" style="max-width:520px;">
        <form method="POST">
            <div class="form-group"><label>Judul</label><input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($buku['judul']); ?>" required></div>
            <div class="form-group"><label>Penulis</label><input type="text" name="penulis" class="form-control" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required></div>
            <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" class="form-control" value="<?php echo htmlspecialchars($buku['penerbit']); ?>" required></div>
            <div class="form-group"><label>Tahun</label><input type="number" name="tahun" class="form-control" value="<?php echo $buku['tahun']; ?>" required></div>
            <div class="form-group"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?php echo $buku['stok']; ?>" min="0" required></div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-warning btn-sm" style="padding:8px 20px;">Update</button>
                <a href="buku.php" class="btn btn-secondary btn-sm" style="padding:8px 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>
</body></html>
