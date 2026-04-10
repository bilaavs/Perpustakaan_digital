<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }
$filter=isset($_GET['status'])?$_GET['status']:'';
$where=$filter?"WHERE p.status='$filter'":'';
$list=fetch_all(query("SELECT p.*,a.nama,a.kelas,b.judul FROM peminjaman p JOIN anggota a ON p.id_anggota=a.id_anggota JOIN buku b ON p.id_buku=b.id_buku $where ORDER BY p.id_peminjaman DESC"));
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Kelola Transaksi</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>📋 Kelola Transaksi</h1><a href="../dashboard_admin.php" class="btn btn-secondary btn-sm">← Dashboard</a></div>
    <?php if(isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div><?php endif; ?>
    <div style="display:flex;gap:6px;margin-bottom:14px;">
        <a href="transaksi.php" class="btn btn-sm <?php echo !$filter?'btn-navy':'btn-secondary'; ?>">Semua</a>
        <a href="transaksi.php?status=dipinjam" class="btn btn-sm <?php echo $filter=='dipinjam'?'btn-warning':'btn-secondary'; ?>">Dipinjam</a>
        <a href="transaksi.php?status=kembali" class="btn btn-sm <?php echo $filter=='kembali'?'btn-success':'btn-secondary'; ?>">Kembali</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>No</th><th>Anggota</th><th>Kelas</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if(count($list)>0): $no=1; foreach($list as $t): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $t['nama']; ?></strong></td>
                    <td><?php echo $t['kelas']; ?></td>
                    <td><?php echo $t['judul']; ?></td>
                    <td><?php echo $t['tgl_pinjam']; ?></td>
                    <td><?php echo $t['tgl_jatuh_tempo']; ?></td>
                    <td><?php echo $t['tgl_kembali']?:'-'; ?></td>
                    <td><?php echo $t['status']=='dipinjam'?'<span class="badge badge-dipinjam">Dipinjam</span>':'<span class="badge badge-kembali">Kembali</span>'; ?></td>
                    <td><?php echo $t['denda']>0?'Rp '.number_format($t['denda'],0,',','.'):'-'; ?></td>
                    <td><a href="transaksi_hapus.php?id=<?php echo $t['id_peminjaman']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="10" style="text-align:center;color:#aaa;padding:24px;">Tidak ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
