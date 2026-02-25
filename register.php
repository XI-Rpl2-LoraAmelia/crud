<!DOCTYPE html>
<html>
<head>
    <title>Halaman Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
        }

        .register-box {
            background: white;
            width: 350px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #d14f79;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            width: 95%;
            padding: 10px;
            background: #d14f79;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #ad3c63;
        }

        a {
            text-decoration: none;
            color: #d14f79;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Daftar Akun Baru</h2>

    <form method="POST" action="registeraksi.php">
        <input type="text" name="username" placeholder="Masukkan Username"><br>
        <input type="text" name="nama" placeholder="Masukkan Nama Lengkap"><br>
        <input type="password" name="password" placeholder="Masukkan Password"><br>
        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>

</body>
</html>
