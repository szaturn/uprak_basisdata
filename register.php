<?php
session_start();
include "config.php";
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $role = 'user';
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        mysqli_query($conn, "INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
        $newUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        $u = mysqli_fetch_assoc($newUser);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['role'] = $u['role'];
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Register - UPRAK</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <header class="header"><h1>UPRAK</h1><p>Buat akun baru</p></header>
  <div style="max-width:420px;margin:40px auto;background:rgba(20,20,30,0.6);padding:20px;border-radius:12px;">
    <?php if(isset($error)) echo '<div style="color:#ff8080">'.htmlspecialchars($error).'</div>'; ?>
    <form method="POST">
      <input name="username" placeholder="Username" required style="width:100%;padding:12px;margin:8px 0;border-radius:8px;">
      <input name="password" type="password" placeholder="Password" required style="width:100%;padding:12px;margin:8px 0;border-radius:8px;">
      <button name="register" style="width:100%;padding:12px;border-radius:8px;background:var(--color-accent-pink);border:none;color:white">Daftar</button>
    </form>
    <div style="margin-top:10px;color:var(--color-text-muted)">
      <a href="login.php" style="color:var(--color-accent-pink)">Sudah punya akun? Login</a>
    </div>
  </div>
</div>
</body>
</html>
