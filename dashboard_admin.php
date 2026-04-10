<?php
require_once 'config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: index.php"); exit(); }
$total_buku    = fetch_one(query("SELECT COUNT(*) as t FROM buku"))['t'];
$total_anggota = fetch_one(query("SELECT COUNT(*) as t FROM anggota"))['t'];
$total_pinjam  = fetch_one(query("SELECT COUNT(*) as t FROM peminjaman WHERE status='dipinjam'"))['t'];
$total_kembali = fetch_one(query("SELECT COUNT(*) as t FROM peminjaman WHERE status='kembali'"))['t'];
$terbaru = fetch_all(query("SELECT p.*,a.nama,a.kelas,b.judul FROM peminjaman p JOIN anggota a ON p.id_anggota=a.id_anggota JOIN buku b ON p.id_buku=b.id_buku ORDER BY p.id_peminjaman DESC LIMIT 8"));
?>
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <a href="dashboard_admin.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-admin">Admin</span></div>
        <a href="logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="greeting">
        <h1>Dashboard Admin 👋</h1>
        <p>Selamat datang, <?php echo $_SESSION['user_name']; ?></p>
    </div>
    <div class="stats">
        <div class="stat-card"><div class="number"><?php echo $total_buku; ?></div><div class="label">📖 Total Buku</div></div>
        <div class="stat-card"><div class="number"><?php echo $total_anggota; ?></div><div class="label">👥 Total Anggota</div></div>
        <div class="stat-card"><div class="number"><?php echo $total_pinjam; ?></div><div class="label">📤 Dipinjam</div></div>
        <div class="stat-card"><div class="number"><?php echo $total_kembali; ?></div><div class="label">✅ Dikembalikan</div></div>
    </div>
    <div class="card">
        <div class="card-header"><h2>⚙️ Menu Kelola</h2></div>
        <div class="menu-grid">
            <a href="admin/buku.php" class="menu-item"><span class="menu-icon">📖</span>Kelola Buku</a>
            <a href="admin/anggota.php" class="menu-item"><span class="menu-icon">👥</span>Kelola Anggota</a>
            <a href="admin/transaksi.php" class="menu-item"><span class="menu-icon">📋</span>Kelola Transaksi</a>
            <a href="admin/transaksi_kembali.php" class="menu-item"><span class="menu-icon">↩️</span>Kembalikan Buku</a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>📋 Transaksi Terbaru</h2>
            <a href="admin/transaksi.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <table>
            <thead><tr><th>Anggota</th><th>Kelas</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
            <tbody>
                <?php if(count($terbaru)>0): foreach($terbaru as $t): ?>
                <tr>
                    <td><strong><?php echo $t['nama']; ?></strong></td>
                    <td><?php echo $t['kelas']; ?></td>
                    <td><?php echo $t['judul']; ?></td>
                    <td><?php echo $t['tgl_pinjam']; ?></td>
                    <td><?php echo $t['tgl_jatuh_tempo']; ?></td>
                    <td><?php echo $t['status']=='dipinjam'?'<span class="badge badge-dipinjam">Dipinjam</span>':'<span class="badge badge-kembali">Kembali</span>'; ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" style="text-align:center;color:#aaa;padding:20px;">Belum ada transaksi</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
