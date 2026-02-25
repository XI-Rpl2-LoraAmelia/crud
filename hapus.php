<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['hapus'])){
    mysqli_query($koneksi, "DELETE FROM pengguna WHERE id='$id'");
    header("location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Data</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            text-align: center;
            padding-top: 70px;
        }
        .box {
            width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 5px #aaa;
        }
        .btn-hapus {
            background: red;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-batal {
            background: gray;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        h3 { color: #333; }
    </style>
</head>
<body>

<div class="box">
    <h3>Apakah Anda yakin ingin menghapus data ini?</h3>

    <p><b>Nama:</b> <?= $d['nama']; ?></p>
    <p><b>Alamat:</b> <?= $d['alamat']; ?></p>
    <p><b>Pekerjaan:</b> <?= $d['pekerjaan']; ?></p>

    <br>

    <form method="POST">
        <button type="submit" name="hapus" class="btn-hapus">Ya, Hapus</button>
        <a href="index.php" class="btn-batal">Batal</a>
    </form>
</div>

</body>
</html>
