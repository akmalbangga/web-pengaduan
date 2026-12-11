<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengaduan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Sistem Pengaduan Mahasiswa</h1>
</header>

<nav>
    <a href="index.php">Dashboard</a>

    <?php if ($_SESSION['role'] === 'admin') : ?>

        <a href="pages/kategori.php">Kategori</a>
        <a href="pages/kelola_pengaduan.php">Kelola Pengaduan</a>

    <?php else : ?>

        <a href="pages/tambah_pengaduan.php">Buat Pengaduan</a>
        <a href="pages/riwayat.php">Riwayat Pengaduan</a>

    <?php endif; ?>

    <a href="auth/logout.php">Logout</a>
</nav>

<main>
    <section>
        <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?></h2>

        <p>Anda login sebagai <?= htmlspecialchars($_SESSION['role']); ?>.</p>
    </section>
</main>

<footer>
    <p>Sistem Pengaduan Mahasiswa</p>
</footer>

</body>
</html>