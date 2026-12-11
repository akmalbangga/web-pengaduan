<?php
session_start();
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'mahasiswa') {
    exit("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    exit("Permintaan tidak valid!");
}

$id = (int) ($_POST['id'] ?? 0);
$user_id = $_SESSION['id'];

$stmt = mysqli_prepare($conn,
    "DELETE FROM pengaduan
    WHERE id = ? AND user_id = ? AND status = 'Pending'");

mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

header("Location: riwayat.php");
exit;