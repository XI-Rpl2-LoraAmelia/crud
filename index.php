<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php");
}
?>
<p align="center">
    Selamat Datang, <b><?php echo $_SESSION['nama']; ?></b>
</p>
<!DOCTYPE html>
<html>
<head>
    <title>Belajar CRUD PHP & MySQL - Belajar Bersama Ibu Lora</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        .judul {
            background-color: #87D1D8;
            padding: 15px;
            text-align: center;
            border-radius: 10px;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 15px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .edit {
            background-color: #fffb00ff;
            margin: 10px;
            padding: 5px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #000000ff;
            text-decoration: none;
        }
        a.edit:hover {
            background: #c4bd00ff;
        }
        .tombol {
            display: inline-block;
            background: #004cffff;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin: 10px;
            text-decoration: none;
        }
        .tombol:hover {
            background: #292dffff;
        }
        .hapus {
            background-color: #ff0000ff;
            margin: 10px;
            padding: 5px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #ffffffff;
            
        }
        a.hapus:hover{
            background : #990000ff;
        }
    </style>
</head>
<body>
    <div class="judul">
        <h1>Selamat Datang di Website Belajar CRUD</h1>
        <h2>Menampilkan Data dari Database</h2>
        <h3>Belajar Bersama Ibu Lora</h3>
    </div>

    <a class="tombol" href="tambah.php">+ Tambah Data Baru</a>
    <a class="tombol" href="logout.php" style="background:#ff0000;">Logout</a>


    <h3 align="center">Data User</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Pekerjaan</th>
            <th>Foto</th>
            <th>Opsi</th>
           
        </tr>

        <?php 
        include "koneksi.php"; 

        $query = mysqli_query($koneksi, "SELECT * FROM pengguna");
        $no = 1;

        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['pekerjaan']; ?></td>
            <td><img src="gambar/<?php echo $data['foto']; ?>" width="70"></td>
            <td>
                <a class="edit" href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
                <a class="hapus" href="hapus.php?id=<?php echo $data['id']; ?>">Hapus</a>
            </td>
        </tr>

        <?php } ?>
    </table>
</body>
</html>
