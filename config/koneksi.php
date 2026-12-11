<?php

$conn = mysqli_connect("localhost", "root", "", "db_pengaduan");

if (!$conn) {
    die("Koneksi gagal!");
}

mysqli_set_charset($conn, "utf8mb4");