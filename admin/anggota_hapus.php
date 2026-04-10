<?php
require_once '../config/database.php';
if (!isLoggedIn() || !isAdmin()) header("Location: ../index.php");

$id = (int)$_GET['id'];
query("DELETE FROM anggota WHERE id_anggota=$id");
$_SESSION['success'] = "Anggota berhasil dihapus!";
header("Location: anggota.php");
exit();
