<?php
require_once '../config/database.php';
if (!isLoggedIn() || !isAdmin()) header("Location: ../index.php");

$id = (int)$_GET['id'];

$t = fetch_one(query("SELECT * FROM peminjaman WHERE id_peminjaman=$id"));
if ($t && $t['status'] === 'dipinjam') {
    query("UPDATE buku SET stok = stok + 1 WHERE id_buku={$t['id_buku']}");
}

query("DELETE FROM peminjaman WHERE id_peminjaman=$id");
$_SESSION['success'] = "Transaksi berhasil dihapus!";
header("Location: transaksi.php");
exit();
