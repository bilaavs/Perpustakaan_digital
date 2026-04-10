<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$id=(int)$_GET['id'];
$a=fetch_one(query("SELECT * FROM anggota WHERE id_anggota=$id"));
if (!$a) { header("Location: anggota.php"); exit(); }
$error='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $u=$_POST['username'];
    if (mysqli_num_rows(query("SELECT * FROM anggota WHERE username='$u' AND id_anggota!=$id"))>0) { $error="Username sudah digunakan!"; }
    else {
        $sql="UPDATE anggota SET nama='{$_POST['nama']}',kelas='{$_POST['kelas']}',no_telp='{$_POST['no_telp']}',username='$u'";
        if (!empty($_POST['password'])) $sql.=",password='".md5($_POST['password'])."'";
        query($sql." WHERE id_anggota=$id");
        $_SESSION['success']="Anggota berhasil diperbarui!";
        header("Location: anggota.php"); exit();
    }
}
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Edit Anggota</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>✏️ Edit Anggota</h1><a href="anggota.php" class="btn btn-secondary btn-sm">← Kembali</a></div>
    <div class="card" style="max-width:480px;">
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($a['nama']); ?>" required></div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" class="form-control" value="<?php echo htmlspecialchars($a['kelas']); ?>" required></div>
            <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telp" class="form-control" value="<?php echo htmlspecialchars($a['no_telp']); ?>"></div>
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($a['username']); ?>" required></div>
            <div class="form-group"><label>Password Baru <small style="color:#aaa;font-weight:400;">(kosongkan jika tidak diubah)</small></label><input type="password" name="password" class="form-control" placeholder="Password baru"></div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-warning btn-sm" style="padding:8px 20px;">Update</button>
                <a href="anggota.php" class="btn btn-secondary btn-sm" style="padding:8px 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>
</body></html>
