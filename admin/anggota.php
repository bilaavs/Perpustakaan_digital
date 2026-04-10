<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$list=fetch_all(query("SELECT * FROM anggota ORDER BY id_anggota DESC"));
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Kelola Anggota</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header">
        <h1>👥 Kelola Anggota</h1>
        <div style="display:flex;gap:8px;">
            <a href="../dashboard_admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
            <a href="anggota_tambah.php" class="btn btn-navy btn-sm">+ Tambah Anggota</a>
        </div>
    </div>
    <?php if(isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div><?php endif; ?>
    <div class="card">
        <table>
            <thead><tr><th>No</th><th>Nama</th><th>Kelas</th><th>No. Telp</th><th>Username</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if(count($list)>0): $no=1; foreach($list as $a): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo htmlspecialchars($a['nama']); ?></strong></td>
                    <td><?php echo htmlspecialchars($a['kelas']); ?></td>
                    <td><?php echo $a['no_telp']?:'-'; ?></td>
                    <td><?php echo htmlspecialchars($a['username']); ?></td>
                    <td><?php echo $a['tgl_daftar']; ?></td>
                    <td style="display:flex;gap:5px;">
                        <a href="anggota_edit.php?id=<?php echo $a['id_anggota']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="anggota_hapus.php?id=<?php echo $a['id_anggota']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Tidak ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
