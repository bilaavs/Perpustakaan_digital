<?php
require_once '../config/database.php';

if (!isLoggedIn() || isAdmin()) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$buku_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$buku = fetch_one(query("SELECT * FROM buku WHERE id_buku = $buku_id"));

if (!$buku) {
    $_SESSION['error'] = "Buku tidak ditemukan!";
    header("Location: ../dashboard_user.php");
    exit();
}

if ($buku['stok'] <= 0) {
    $_SESSION['error'] = "Stok buku habis!";
    header("Location: ../dashboard_user.php");
    exit();
}

$tgl_pinjam      = date('Y-m-d');
$tgl_jatuh_tempo = date('Y-m-d', strtotime('+7 days'));

$q = "INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_jatuh_tempo, status)
      VALUES ($user_id, $buku_id, '$tgl_pinjam', '$tgl_jatuh_tempo', 'dipinjam')";

if (query($q)) {
    query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $buku_id");
    $_SESSION['success'] = "Peminjaman berhasil!";
} else {
    $_SESSION['error'] = "Peminjaman gagal!";
}

header("Location: ../dashboard_user.php");
exit();
?>
