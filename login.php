<?php
session_start();
include "config.php";
if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = md5($_POST['password']);
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    $user = mysqli_fetch_assoc($q);
    if ($user) {
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['role']=$user['role'];
        header('Location: index.php');
        exit();
    } else {
        $err = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login - GABUT</title>
<link rel="stylesheet" href="style.css">
<style>
/* small override for login form */
.auth-wrapper{max-width:420px;margin:40px auto;padding:20px;background:rgba(20,20,30,0.6);border-radius:12px;}
.auth-wrapper input{width:100%;padding:12px;margin:8px 0;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:var(--color-bg-secondary);color:var(--color-text-primary)}
.auth-wrapper button{width:100%;padding:12px;border-radius:8px;border:none;background:var(--color-accent-pink);color:white;font-weight:600}
.error{color:#ff8080;margin-bottom:8px}
.auth-links{margin-top:10px;color:var(--color-text-muted)}
</style>
</head>
<body>
<div class="container">
  <header class="header"><h1>UPRAK</h1><p>Login ke akunmu</p></header>
  <div class="auth-wrapper">
    <?php if(isset($err)) echo '<div class="error">'.htmlspecialchars($err).'</div>'; ?>
    <form method="POST">
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <button name="login">Login</button>
    </form>
    <div class="auth-links">
      <a href="register.php" style="color:var(--color-accent-pink)">Belum punya akun? Daftar</a>
    </div>
  </div>
</div>
</body>
</html>
