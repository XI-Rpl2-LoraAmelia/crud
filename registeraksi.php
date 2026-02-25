<?php
include "koneksi.php";

$username = $_POST['username'];
$nama     = $_POST['nama'];
$password = $_POST['password'];

mysqli_query($koneksi, "INSERT INTO users VALUES('', '$username', '$password', '$nama')");

echo "Registrasi berhasil! Silakan <a href='login.php'>login</a>";
?>
