<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    header("Location: " . (isAdmin() ? "dashboard_admin.php" : "dashboard_user.php"));
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username     = $_POST['username'];
    $password     = md5($_POST['password']);
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];

    $cek = query("SELECT * FROM admin WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $q = "INSERT INTO admin (username, password, nama_lengkap, email) VALUES ('$username', '$password', '$nama_lengkap', '$email')";
        if (query($q)) {
            $success = "Pendaftaran admin berhasil!";
        } else {
            $error = "Pendaftaran gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-bg">
    <div class="auth-card" style="max-width:440px;">
        <div class="auth-logo">
            <div class="icon-circle">👨‍💼</div>
            <h1>Daftar Admin</h1>
            <p>Khusus untuk Administrator</p>
        </div>

        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <a href="index.php" class="btn btn-navy btn-block">Pergi ke Login</a>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username admin" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email (opsional)">
            </div>
            <button type="submit" class="btn btn-navy btn-block">Daftar Admin</button>
        </form>
        <p class="auth-footer">Sudah punya akun? <a href="index.php" class="link-amber">Login</a></p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
