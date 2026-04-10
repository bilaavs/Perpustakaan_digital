<?php
require_once '../config/database.php';
if (!isLoggedIn()||!isAdmin()) { header("Location: ../index.php"); exit(); }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['kembalikan'])) {
    $pid  = (int)$_POST['id_peminjaman'];
    $p    = fetch_one(query("SELECT * FROM peminjaman WHERE id_peminjaman=$pid AND status='dipinjam'"));
    if ($p) {
        $tgl   = date('Y-m-d');
        $denda = 0;
        if ($tgl > $p['tgl_jatuh_tempo']) {
            $denda = (new DateTime($p['tgl_jatuh_tempo']))->diff(new DateTime($tgl))->days * 1000;
        }
        query("UPDATE peminjaman SET tgl_kembali='$tgl', status='kembali', denda=$denda WHERE id_peminjaman=$pid");
        query("UPDATE buku SET stok=stok+1 WHERE id_buku={$p['id_buku']}");
        $_SESSION['success'] = "Buku berhasil dikembalikan!" . ($denda > 0 ? " Denda: Rp ".number_format($denda,0,',','.') : " Tidak ada denda.");
    }
    header("Location: transaksi_kembali.php"); exit();
}

// Filter pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where  = "WHERE p.status='dipinjam'";
if ($search) $where .= " AND (a.nama LIKE '%$search%' OR b.judul LIKE '%$search%')";

$list = fetch_all(query("
    SELECT p.*, a.nama, a.kelas, b.judul
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN buku b ON p.id_buku = b.id_buku
    $where
    ORDER BY p.tgl_jatuh_tempo ASC
"));
?>
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kembalikan Buku - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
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
        <h1>↩️ Kembalikan Buku</h1>
        <a href="../dashboard_admin.php" class="btn btn-secondary btn-sm">← Dashboard</a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card">
        <!-- Search -->
        <div class="search-wrap" style="margin-bottom:16px;">
            <span class="search-icon">🔍</span>
            <form method="GET" style="display:flex;gap:8px;">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama anggota atau judul buku..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-navy btn-sm">Cari</button>
                <?php if($search): ?><a href="transaksi_kembali.php" class="btn btn-secondary btn-sm">Reset</a><?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Kelas</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Estimasi Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($list)>0): $no=1; foreach($list as $t):
                    $today    = date('Y-m-d');
                    $terlambat = $today > $t['tgl_jatuh_tempo'];
                    $denda_est = 0;
                    if ($terlambat) {
                        $denda_est = (new DateTime($t['tgl_jatuh_tempo']))->diff(new DateTime($today))->days * 1000;
                    }
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo htmlspecialchars($t['nama']); ?></strong></td>
                    <td><?php echo htmlspecialchars($t['kelas']); ?></td>
                    <td><?php echo htmlspecialchars($t['judul']); ?></td>
                    <td><?php echo $t['tgl_pinjam']; ?></td>
                    <td>
                        <?php echo $t['tgl_jatuh_tempo']; ?>
                        <?php if($terlambat): ?>
                            <span class="badge badge-terlambat" style="margin-left:5px;">Terlambat</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($denda_est > 0): ?>
                            <span style="color:#dc2626;font-weight:600;">Rp <?php echo number_format($denda_est,0,',','.'); ?></span>
                        <?php else: ?>
                            <span style="color:#059669;">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id_peminjaman" value="<?php echo $t['id_peminjaman']; ?>">
                            <button type="submit" name="kembalikan"
                                class="btn btn-warning btn-sm"
                                onclick="return confirm('Proses pengembalian buku ini?')">
                                ↩ Kembalikan
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="8" style="text-align:center;color:#aaa;padding:24px;">Tidak ada buku yang sedang dipinjam</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
