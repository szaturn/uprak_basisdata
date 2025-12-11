<?php
// Edit DB credentials if needed
$conn = mysqli_connect('localhost','root','','db_todolist');
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>