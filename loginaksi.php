<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$cek = mysqli_fetch_array($data);

if($cek && $password == $cek['password']){
    $_SESSION['status'] = "login";
    $_SESSION['nama'] = $cek['nama'];
    header("location:index.php");
} else {
    echo "Login gagal, salah username atau password!";
}
?>
