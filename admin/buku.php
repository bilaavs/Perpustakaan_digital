<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$search=isset($_GET['search'])?$_GET['search']:'';
$where=$search?"WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%'":'';
$list=fetch_all(query("SELECT * FROM buku $where ORDER BY id_buku DESC"));
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Kelola Buku</title><link rel="stylesheet" href="../style.css"></head>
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
        <h1>📖 Kelola Buku</h1>
        <div style="display:flex;gap:8px;">
            <a href="../dashboard_admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
            <a href="buku_tambah.php" class="btn btn-navy btn-sm">+ Tambah Buku</a>
        </div>
    </div>
    <?php if(isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div><?php endif; ?>
    <div class="card">
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <form method="GET" style="display:flex;gap:8px;">
                <input type="text" name="search" class="form-control" placeholder="Cari judul atau penulis..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-navy btn-sm">Cari</button>
                <?php if($search): ?><a href="buku.php" class="btn btn-secondary btn-sm">Reset</a><?php endif; ?>
            </form>
        </div>
        <table>
            <thead><tr><th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if(count($list)>0): $no=1; foreach($list as $b): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo htmlspecialchars($b['judul']); ?></strong></td>
                    <td><?php echo htmlspecialchars($b['penulis']); ?></td>
                    <td><?php echo htmlspecialchars($b['penerbit']); ?></td>
                    <td><?php echo $b['tahun']; ?></td>
                    <td><?php echo $b['stok']; ?></td>
                    <td style="display:flex;gap:5px;">
                        <a href="buku_edit.php?id=<?php echo $b['id_buku']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="buku_hapus.php?id=<?php echo $b['id_buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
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
