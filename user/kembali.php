<?php
require_once '../config/database.php';
if (!isLoggedIn()||isAdmin()) { header("Location: ../index.php"); exit(); }
$uid=$_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['kembalikan'])) {
    $pid=(int)$_POST['peminjaman_id'];
    $p=fetch_one(query("SELECT * FROM peminjaman WHERE id_peminjaman=$pid AND id_anggota=$uid AND status='dipinjam'"));
    if ($p) {
        $tgl=date('Y-m-d'); $denda=0;
        if ($tgl>$p['tgl_jatuh_tempo'])
            $denda=(new DateTime($p['tgl_jatuh_tempo']))->diff(new DateTime($tgl))->days*1000;
        if (query("UPDATE peminjaman SET tgl_kembali='$tgl',status='kembali',denda=$denda WHERE id_peminjaman=$pid")) {
            query("UPDATE buku SET stok=stok+1 WHERE id_buku=".$p['id_buku']);
            $_SESSION['success']="Pengembalian berhasil!".($denda>0?" Denda: Rp ".number_format($denda,0,',','.'):" Tidak ada denda.");
        } else { $_SESSION['error']="Pengembalian gagal!"; }
    }
    header("Location: kembali.php"); exit();
}
$list=fetch_all(query("SELECT p.*,b.judul FROM peminjaman p JOIN buku b ON p.id_buku=b.id_buku WHERE p.id_anggota=$uid AND p.status='dipinjam'"));
?>
<!DOCTYPE html><html lang="id">
<head><meta charset="UTF-8"><title>Kembalikan Buku</title><link rel="stylesheet" href="../style.css"></head>
<body>
<nav class="navbar">
    <a href="../dashboard_user.php" class="navbar-brand"><div class="brand-box">📖</div> Perpustakaan Digital</a>
    <div class="navbar-right">
        <div class="navbar-user"><span>👤 <?php echo $_SESSION['user_name']; ?></span><span class="badge-role-user">User</span></div>
        <a href="../logout.php" class="btn-keluar">→ Keluar</a>
    </div>
</nav>
<div class="container">
    <div class="page-header"><h1>↩️ Kembalikan Buku</h1><a href="../dashboard_user.php" class="btn btn-secondary btn-sm">← Dashboard</a></div>
    <?php if(isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div><?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?><div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div><?php endif; ?>
    <div class="card">
        <?php if(count($list)>0): ?>
        <table>
            <thead><tr><th>No</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; foreach($list as $p): $late=date('Y-m-d')>$p['tgl_jatuh_tempo']; ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $p['judul']; ?></strong></td>
                    <td><?php echo $p['tgl_pinjam']; ?></td>
                    <td><?php echo $p['tgl_jatuh_tempo']; ?> <?php if($late) echo '<span class="badge badge-terlambat" style="margin-left:5px;">Terlambat</span>'; ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="peminjaman_id" value="<?php echo $p['id_peminjaman']; ?>">
                            <button type="submit" name="kembalikan" class="btn btn-warning btn-sm">Kembalikan</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">Tidak ada buku yang sedang dipinjam.</div>
        <?php endif; ?>
    </div>
</div>
</body></html>
