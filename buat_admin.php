<?php
if (PHP_SAPI !== 'cli') {
    exit("Akses ditolak!");
}

require_once "config/koneksi.php";

$nama = "Administrator";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,
    "INSERT INTO users (nama, username, password, role)
    VALUES (?, ?, ?, 'admin')");

mysqli_stmt_bind_param($stmt, "sss",
    $nama, $username, $password);

mysqli_stmt_execute($stmt);

echo "Admin berhasil dibuat!";