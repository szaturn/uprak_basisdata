<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$text = mysqli_real_escape_string($conn, $_POST['text']);
$date = $_POST['date'] ? mysqli_real_escape_string($conn, $_POST['date']) : NULL;
$time = $_POST['time'] ? mysqli_real_escape_string($conn, $_POST['time']) : NULL;
$uid = $_SESSION['user_id'];
mysqli_query($conn, "INSERT INTO tasks (text,date,time,completed,user_id) VALUES ('$text', ".($date? "'$date'": "NULL").", ".($time? "'$time'":"NULL").", 0, $uid)");
header('Location: index.php');
exit();
?>