<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
$id = intval($_GET['id']);
if ($_SESSION['role'] == 'admin') {
    mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
} else {
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "DELETE FROM tasks WHERE id=$id AND user_id=$uid");
}
header('Location: index.php');
exit();
?>