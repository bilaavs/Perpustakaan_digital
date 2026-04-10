<?php
require_once 'config/database.php';
if (isLoggedIn()) { header("Location: ".(isAdmin()?"dashboard_admin.php":"dashboard_user.php")); exit(); }
$error='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $u=trim($_POST['username']); $p=md5($_POST['password']);
    $r=query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($r)>0) {
        $a=fetch_one($r);
        $_SESSION['logged_in']=true; $_SESSION['role']='admin';
        $_SESSION['user_id']=$a['id_admin']; $_SESSION['user_name']=$a['nama_lengkap'];
        header("Location: dashboard_admin.php"); exit();
    }
    $r=query("SELECT * FROM anggota WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($r)>0) {
        $a=fetch_one($r);
        $_SESSION['logged_in']=true; $_SESSION['role']='user';
        $_SESSION['user_id']=$a['id_anggota']; $_SESSION['user_name']=$a['nama']; $_SESSION['user_kelas']=$a['kelas'];
        header("Location: dashboard_user.php"); exit();
    }
    $error="Username atau password salah!";
}
?>
<!DOCTYPE html><html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-bg">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="icon-circle">📖</div>
            <h1>Perpustakaan Digital</h1>
            <p>Masuk ke akun Anda</p>
        </div>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" placeholder="Masukkan password" required></div>
            <button type="submit" class="btn btn-navy btn-block">Login</button>
        </form>
        <p class="auth-footer">Belum punya akun? <a href="register.php" class="link-amber">Daftar Anggota</a> · <a href="register_admin.php" class="link-amber">Daftar Admin</a></p>
        <div class="demo-info">Demo: admin/admin123 &nbsp;|&nbsp; budi/budi123</div>
    </div>
</div>
</body></html>
