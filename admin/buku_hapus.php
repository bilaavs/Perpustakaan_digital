<?php
require_once '../config/database.php';
if (!isLoggedIn() || !isAdmin()) header("Location: ../index.php");

$id = (int)$_GET['id'];
query("DELETE FROM buku WHERE id_buku=$id");
$_SESSION['success'] = "Buku berhasil dihapus!";
header("Location: buku.php");
exit();
