<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id");
$task = mysqli_fetch_assoc($q);
if (!$task) die('Task tidak ditemukan');

// only owner or admin can edit
if ($_SESSION['role'] != 'admin' && $task['user_id'] != $_SESSION['user_id']) {
    die('Tidak punya izin untuk mengedit task ini.');
}

if (isset($_POST['save'])) {
    $text = mysqli_real_escape_string($conn, $_POST['text']);
    $date = $_POST['date'] ? mysqli_real_escape_string($conn, $_POST['date']) : NULL;
    $time = $_POST['time'] ? mysqli_real_escape_string($conn, $_POST['time']) : NULL;
    $comp = isset($_POST['completed']) ? 1 : 0;
    mysqli_query($conn, "UPDATE tasks SET text='$text', date=".($date? "'$date'": "NULL").", time=".($time? "'$time'":"NULL").", completed=$comp WHERE id=$id");
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit - GABUT</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<header class="header"><h1>GABUT</h1><p>Edit tugas</p></header>
<div style="max-width:640px;margin:30px auto;background:rgba(20,20,30,0.6);padding:18px;border-radius:12px;">
<form method="POST">
<label>Nama tugas</label>
<input type="text" name="text" value="<?php echo htmlspecialchars($task['text']); ?>" style="width:100%;padding:10px;margin:8px 0;border-radius:8px"><br>
<label>Tanggal</label>
<input type="date" name="date" value="<?php echo $task['date']; ?>"><br>
<label>Waktu</label>
<input type="time" name="time" value="<?php echo $task['time']; ?>"><br>
<label><input type="checkbox" name="completed" <?php echo $task['completed'] ? 'checked' : ''; ?>> Selesai</label><br><br>
<button name="save" style="padding:10px;border-radius:8px;background:var(--color-accent-pink);color:white;border:none">Simpan</button>
</form>
<br><a href="index.php" style="color:var(--color-accent-pink)">Kembali</a>
</div>
</div>
</body>
</html>
