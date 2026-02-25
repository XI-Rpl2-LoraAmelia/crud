<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
        }

        td {
            padding: 10px;
            font-size: 16px;
        }

        input[type="text"],
        textarea {
            width: 95%;
            padding: 8px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            height: 70px;
            resize: none;
        }

        .btn-update {
            background: #28a745;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-update:hover {
            background: #218838;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            font-size: 14px;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Pengguna</h2>

   <form method="post" action="editaksi.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

        <table>
            <tr>
                <td><b>Nama</b></td>
                <td>
                    <input type="text" name="nama" value="<?php echo $d['nama']; ?>">
                </td>
            </tr>

            <tr>
                <td><b>Alamat</b></td>
                <td>
                    <textarea name="alamat"><?php echo $d['alamat']; ?></textarea>
                </td>
            </tr>

            <tr>
                <td><b>Pekerjaan</b></td>
                <td>
                    <input type="text" name="pekerjaan" value="<?php echo $d['pekerjaan']; ?>">
                </td>
            </tr>
            <tr>
                <td><b>Foto</b></td>
                <td>
                    <input type="file" name="foto">
                    <br>
                    <small>Foto saat ini:</small><br>
                    <img src="gambar/<?php echo $d['foto']; ?>" width="80">
                </td>
            </tr>


            <tr>
                <td colspan="2" style="text-align:center;">
                    <button type="submit" class="btn-update">Simpan Perubahan</button>
                </td>
            </tr>
        </table>
    </form>

    <a href="index.php" class="btn-kembali">← Kembali ke Halaman Utama</a>
</div>

</body>
</html>
