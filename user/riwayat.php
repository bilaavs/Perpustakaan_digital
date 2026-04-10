<?php
require_once '../config/database.php';
if (!isLoggedIn()||isAdmin()) { header("Location: ../index.php"); exit(); }
$uid=$_SESSION['user_id'];
$list=fetch_all(query("SELECT p.*,b.judul FROM peminjaman p JOIN buku b ON p.id_buku=b.id_buku WHERE p.id_anggota=$uid ORDER BY p.id_peminjaman DESC"));
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Riwayat Peminjaman</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_user.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-user">User</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>📋 Riwayat Peminjaman</h1><a href="../dashboard_user.php" class="btn btn-secondary btn-sm">← Dashboard</a></div>
    <div class="card">
        <table>
            <thead><tr><th>No</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr></thead>
            <tbody>
                <?php if(count($list)>0): $no=1; foreach($list as $r): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $r['judul']; ?></strong></td>
                    <td><?php echo $r['tgl_pinjam']; ?></td>
                    <td><?php echo $r['tgl_jatuh_tempo']; ?></td>
                    <td><?php echo $r['tgl_kembali']?:'-'; ?></td>
                    <td><?php echo $r['status']=='dipinjam'?'<span class="badge badge-dipinjam">Dipinjam</span>':'<span class="badge badge-kembali">Kembali</span>'; ?></td>
                    <td><?php echo $r['denda']>0?'Rp '.number_format($r['denda'],0,',','.'):'-'; ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" style="text-align:center;color:#aaa;padding:24px;">Belum ada riwayat</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
