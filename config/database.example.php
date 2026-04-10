<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'perpustakaan_digital';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());

session_start();

function query($sql) { global $conn; return mysqli_query($conn, $sql); }
function fetch_all($r) { return mysqli_fetch_all($r, MYSQLI_ASSOC); }
function fetch_one($r) { return mysqli_fetch_assoc($r); }
function isLoggedIn() { return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true; }
function isAdmin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function isUser()  { return isset($_SESSION['role']) && $_SESSION['role'] === 'user'; }
?>
