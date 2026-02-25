<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$pekerjaan = $_POST['pekerjaan'];

$foto_lama = mysqli_fetch_array(mysqli_query($koneksi, "SELECT foto FROM pengguna WHERE id='$id'"))['foto'];

if($_FILES['foto']['name'] != ""){
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "gambar/".$foto);

    mysqli_query($koneksi, "UPDATE pengguna SET nama='$nama', alamat='$alamat', pekerjaan='$pekerjaan', foto='$foto' WHERE id='$id'");
} else {
    mysqli_query($koneksi, "UPDATE pengguna SET nama='$nama', alamat='$alamat', pekerjaan='$pekerjaan' WHERE id='$id'");
}

header("location:index.php");
?>
