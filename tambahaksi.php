<?php
include "koneksi.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$pekerjaan = $_POST['pekerjaan'];
$foto = $_FILES['foto']['name'];         
$lokasi = $_FILES['foto']['tmp_name'];    

move_uploaded_file($lokasi, "gambar/".$foto);

mysqli_query($koneksi, "INSERT INTO pengguna VALUES ('', '$nama', '$alamat', '$pekerjaan', '$foto')");

header("location:index.php");
if($query){
    echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
}else{
    echo "<script>alert('Gagal menyimpan data!'); window.location='input.php';</script>";
}
?>

