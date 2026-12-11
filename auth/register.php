<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

$error = "";

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama === "" || $username === "" || strlen($password) < 8) {
        $error = "Data tidak valid atau password kurang dari 8 karakter!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO users (nama, username, password, role)
                VALUES (?, ?, ?, 'mahasiswa')");

            mysqli_stmt_bind_param($stmt, "sss",
                $nama, $username, $hash);

            mysqli_stmt_execute($stmt);

            header("Location: login.php");
            exit;

        } catch (mysqli_sql_exception $e) {
            $error = "Pendaftaran gagal. Username mungkin sudah digunakan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>Daftar Akun Mahasiswa</h1>

<div class="auth-box">

<p><?= htmlspecialchars($error); ?></p>

<form method="POST">
    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" maxlength="100" required><br><br>

    <label>Username</label><br>
    <input type="text" name="username" maxlength="50" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <button name="daftar">Daftar</button>
</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>

</div>
</body>
</html>