<?php
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . "/../config/koneksi.php";

if (($_SESSION['role'] ?? '') !== 'mahasiswa') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['id'];

$stmt = mysqli_prepare($conn,
    "SELECT pengaduan.*, kategori.nama_kategori
    FROM pengaduan
    JOIN kategori ON pengaduan.kategori_id = kategori.id
    WHERE pengaduan.user_id = ?
    ORDER BY pengaduan.id DESC");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Riwayat Pengaduan</h1>
</header>

<nav>
    <a href="../index.php">Kembali</a>
    <a href="tambah_pengaduan.php">Buat Pengaduan</a>
</nav>

<main>
    <?php if (mysqli_num_rows($data) === 0) : ?>
        <p>Belum ada pengaduan.</p>
    <?php endif; ?>

    <?php while ($row = mysqli_fetch_assoc($data)) : ?>

        <section style="margin-bottom: 20px;">

            <h2><?= htmlspecialchars($row['judul']); ?></h2>

            <p>Kategori: <?= htmlspecialchars($row['nama_kategori']); ?></p>

            <p><?= htmlspecialchars($row['isi']); ?></p>

            <?php if (!empty($row['foto'])) : ?>
                <img src="../assets/uploads/<?= htmlspecialchars($row['foto']); ?>"
                     width="150" alt="Bukti pengaduan">
            <?php endif; ?>

            <p>Status: <strong>
                <?= htmlspecialchars($row['status']); ?>
            </strong></p>

            <p>Tanggal: <?= htmlspecialchars($row['tanggal']); ?></p>

            <p>Tanggapan Admin:
                <?= htmlspecialchars($row['tanggapan'] ?? 'Belum ada tanggapan'); ?>
            </p>

            <?php if ($row['status'] === 'Pending') : ?>

    <a href="edit_pengaduan.php?id=<?= $row['id']; ?>">
        Edit
    </a>

    <form action="hapus_pengaduan.php" method="POST">

        <input type="hidden" name="csrf"
            value="<?= htmlspecialchars($_SESSION['csrf']); ?>">

        <input type="hidden" name="id"
            value="<?= $row['id']; ?>">

        <button onclick="return confirm('Hapus pengaduan?')">
            Hapus
        </button>

    </form>

<?php endif; ?>

        </section>

    <?php endwhile; ?>
</main>

<footer>Sistem Pengaduan Mahasiswa</footer>

</body>
</html>