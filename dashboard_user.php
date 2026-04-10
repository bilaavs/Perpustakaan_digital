<?php
require_once 'config/database.php';
if (!isLoggedIn()||isAdmin()) { header("Location: index.php"); exit(); }
$uid = $_SESSION['user_id'];
$search = isset($_GET['search'])?$_GET['search']:'';
$where  = $search?"WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%'":'';
$buku_list    = fetch_all(query("SELECT * FROM buku $where ORDER BY judul"));
$pinjam_aktif = fetch_one(query("SELECT COUNT(*) as t FROM peminjaman WHERE id_anggota=$uid AND status='dipinjam'"))['t'];
$colors = ['🔵','🔴','🟢','🟠','🟣','🟡','🟤','🔶','🔷'];
?>
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <a href="dashboard_user.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-user">User</span></div>
        <a href="logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <?php if(isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div><?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?><div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div><?php endif; ?>

    <div class="greeting">
        <h1>Halo, <?php echo $_SESSION['user_name']; ?>! 👋</h1>
        <p><?php echo $_SESSION['user_kelas']; ?> · <?php echo $pinjam_aktif; ?> buku dipinjam</p>
    </div>

    <?php if($pinjam_aktif>0): ?>
    <div class="card">
        <div class="card-header">
            <h2>📋 Buku Dipinjam</h2>
            <a href="user/kembali.php" class="btn btn-warning btn-sm">↩ Kembalikan</a>
        </div>
        <table>
            <thead><tr><th>Judul</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
            <tbody>
                <?php $pl=fetch_all(query("SELECT p.*,b.judul FROM peminjaman p JOIN buku b ON p.id_buku=b.id_buku WHERE p.id_anggota=$uid AND p.status='dipinjam'"));
                foreach($pl as $p): $late=date('Y-m-d')>$p['tgl_jatuh_tempo']; ?>
                <tr>
                    <td><strong><?php echo $p['judul']; ?></strong></td>
                    <td><?php echo $p['tgl_pinjam']; ?></td>
                    <td><?php echo $p['tgl_jatuh_tempo']; ?></td>
                    <td><?php echo $late?'<span class="badge badge-terlambat">Terlambat</span>':'<span class="badge badge-dipinjam">Dipinjam</span>'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2>📚 Katalog Buku</h2>
            <a href="user/riwayat.php" class="btn btn-secondary btn-sm">Riwayat</a>
        </div>
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <form method="GET">
                <input type="text" name="search" class="form-control" placeholder="Cari judul, pengarang..." value="<?php echo htmlspecialchars($search); ?>" onchange="this.form.submit()">
            </form>
        </div>
        <?php if(count($buku_list)>0): ?>
        <div class="book-grid">
            <?php $i=0; foreach($buku_list as $b): ?>
            <div class="book-item">
                <div style="flex:1;min-width:0;">
                    <div class="book-title"><?php echo $colors[$i%count($colors)]; ?> <?php echo htmlspecialchars($b['judul']); ?></div>
                    <div class="book-author"><?php echo htmlspecialchars($b['penulis']); ?></div>
                    <span class="book-tag">Stok: <?php echo $b['stok']; ?></span>
                </div>
                <?php if($b['stok']>0): ?>
                    <a href="user/pinjam.php?id=<?php echo $b['id_buku']; ?>" class="btn-pinjam" onclick="return confirm('Pinjam buku ini?')">Pinjam</a>
                <?php else: ?>
                    <span style="background:#ede9e0;color:#aaa;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;flex-shrink:0;">Habis</span>
                <?php endif; ?>
            </div>
            <?php $i++; endforeach; ?>
        </div>
        <?php else: ?>
        <p style="text-align:center;color:#aaa;padding:24px 0;">Tidak ada buku ditemukan</p>
        <?php endif; ?>
    </div>
</div>
</body></html>
