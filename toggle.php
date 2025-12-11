<?php
session_start();
include "config.php";
if (!isset($_SESSION['user_id'])) { http_response_code(401); echo 'unauth'; exit(); }
$id = intval($_POST['id']);
$q = mysqli_query($conn, "SELECT completed,user_id FROM tasks WHERE id=$id");
$t = mysqli_fetch_assoc($q);
if (!$t) { http_response_code(404); echo 'notfound'; exit(); }
// allow toggle if admin or owner
if ($_SESSION['role'] != 'admin' && $t['user_id'] != $_SESSION['user_id']) { http_response_code(403); echo 'forbidden'; exit(); }
$new = $t['completed'] ? 0 : 1;
mysqli_query($conn, "UPDATE tasks SET completed=$new WHERE id=$id");
echo 'ok';
?>