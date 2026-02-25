<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Pengguna</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #ffffffff; 
        }
        h2 { 
            text-align: center; 
            color: #0059ffff;
        }
        table { 
            background: #d2d2d2ff; 
            border-collapse: collapse; 
            width: 60%; 
            margin: 0 auto; 
            box-shadow: 0 2px 5px rgba(255, 0, 0, 0.1); 
            border-radius:5px;
            padding: 20px;
        }
        td {
             padding: 15px 50px;
            }
        input, textarea {
             width: 90%; 
             padding: 8px; 
            }
        input[type=submit] { 
            background-color: blue; 
            color: white; 
            cursor: pointer; 
            border: none; 
            border-radius: 5px; 
        }
        input[type=submit]:hover { 
            background-color: darkblue; 
        }
    </style>
</head>
<body>
    <h2>Form Tambah Data Pengguna</h2>
    <form method="post" action="tambahaksi.php" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat" required></textarea></td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td><input type="text" name="pekerjaan" required></td>
            </tr>
             <tr>
                <td>Foto</td>
                <td><input type="file" name="foto"></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Simpan">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>

